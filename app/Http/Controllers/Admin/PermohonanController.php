<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Models\PermohonanDomain;
use App\Models\RiwayatKeputusan;
use App\Models\RiwayatPermohonan;
use App\Models\DokumenPermohonan;
use App\Models\Desa;
use App\Models\Domain;
use App\Models\SuratTindakLanjut;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PermohonanController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DAFTAR PERMOHONAN
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $filters = [
            ['key' => null, 'label' => 'Semua'],
            ['key' => 'diajukan', 'label' => 'Diajukan'],
            ['key' => 'diverifikasi', 'label' => 'Diverifikasi'],
            ['key' => 'perlu_revisi', 'label' => 'Perlu revisi'],
            ['key' => 'disetujui', 'label' => 'Disetujui'],
        ];

        $status = $request->query('status');

        if (!array_key_exists(
            (string) $status,
            PermohonanDomain::STATUS_META
        )) {
            $status = null;
        }

        $q = trim((string) $request->query('q'));

        $daftar = PermohonanDomain::with('desa.kecamatan')
            ->when($status, fn ($qr) =>
                $qr->where('status', $status)
            )
            ->when($q !== '', fn ($qr) =>
                $qr->where(function ($w) use ($q) {
                    $w->where(
                        'nama_domain_diajukan',
                        'like',
                        "%{$q}%"
                    )
                    ->orWhere(
                        'nomor_permohonan',
                        'like',
                        "%{$q}%"
                    )
                    ->orWhereHas('desa', fn ($d) =>
                        $d->where(
                            'nama_desa',
                            'like',
                            "%{$q}%"
                        )
                        ->orWhereHas('kecamatan', fn ($k) =>
                            $k->where(
                                'nama_kecamatan',
                                'like',
                                "%{$q}%"
                            )
                        )
                    );
                })
            )
            ->orderByDesc('tanggal_pengajuan')
            ->paginate(10)
            ->withQueryString();

        return view('admin.permohonan.index', compact(
            'daftar',
            'filters',
            'status',
            'q'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | DETAIL PERMOHONAN
    |--------------------------------------------------------------------------
    */


    public function show(int $id)
    {
        $p = DB::transaction(function () use ($id) {

            $permohonan = PermohonanDomain::lockForUpdate()
                ->findOrFail($id);

            // Jika permohonan baru diajukan, ubah menjadi diverifikasi.
            if ($permohonan->status === 'diajukan') {

                $statusSebelumnya = $permohonan->status;

                $permohonan->update([
                    'status' => 'diverifikasi',
                    'petugas_id' => auth()->id(),
                ]);

                RiwayatPermohonan::create([
                    'permohonan_id' => $permohonan->id,
                    'status_sebelumnya' => $statusSebelumnya,
                    'status_sesudahnya' => 'diverifikasi',
                    'catatan' => 'Permohonan mulai diverifikasi oleh Admin.',
                    'diubah_oleh' => auth()->id(),
                ]);
            }

            return $permohonan;
        });

        // Ambil seluruh relasi.
        $p->load([
            'desa.kecamatan',
            'pemohon',
            'dokumen',
            'keputusan.petugas',
            'riwayat.diubahOleh',
            'domain',
            'suratTindakLanjut.domain',
        ]);

        // Jika sudah disetujui atau selesai, pastikan draft surat tersedia.
        if (in_array($p->status, ['disetujui', 'selesai'])) {

            $domain = $p->domain;

            if ($domain) {

                $surat = SuratTindakLanjut::firstOrCreate(
                    [
                        'permohonan_id' => $p->id,
                    ],
                    [
                        'domain_id' => $domain->id,
                        'nameserver' => $domain->nameserver,
                        'status' => 'draft',
                    ]
                );

            } else {
                $surat = null;
            }

        } else {
            $surat = null;
        }

        // Muat ulang relasi surat.
        $p->load('suratTindakLanjut.domain');

        $surat = $p->suratTindakLanjut;

        $meta = $p->statusMeta();

        $bisaDiputuskan = in_array(
            $p->status,
            ['diajukan', 'diverifikasi']
        );

        return view(
            'admin.permohonan.show',
            compact('p', 'meta', 'bisaDiputuskan', 'surat')
        );
    }



    /*
    |--------------------------------------------------------------------------
    | PROSES KEPUTUSAN ADMIN
    |--------------------------------------------------------------------------
    */

    public function keputusan(Request $request, int $id)
    {
        // Validasi keputusan.
        $data = $request->validate([
            'aksi' => [
                'required',
                Rule::in(['setujui', 'revisi', 'tolak']),
            ],

            'keterangan' => [
                'nullable',
                'string',
                'max:1000',
                Rule::requiredIf(
                    in_array(
                        $request->input('aksi'),
                        ['revisi', 'tolak']
                    )
                ),
            ],
        ]);

        // Tentukan status baru.
        $statusBaru = [
            'setujui' => 'disetujui',
            'revisi' => 'perlu_revisi',
            'tolak' => 'ditolak',
        ][$data['aksi']];

        $alasan = filled($data['keterangan'] ?? null)
            ? trim($data['keterangan'])
            : null;

        $label = PermohonanDomain::STATUS_META[$statusBaru]['label'];

        DB::transaction(function () use (
            $id,
            $request,
            $statusBaru,
            $alasan,
            $label
        ) {

            $p = PermohonanDomain::with('pemohon')
                ->lockForUpdate()
                ->findOrFail($id);

            // Pastikan hanya permohonan yang masih diproses
            // yang dapat diberikan keputusan.
            abort_unless(
                in_array(
                    $p->status,
                    ['diajukan', 'diverifikasi']
                ),
                403
            );

            // 1. Simpan status sebelumnya.
            $statusSebelumnya = $p->status;


            // 2. Jika disetujui, hubungkan data Desa.
            if ($statusBaru === 'disetujui') {

                if (!$p->kecamatan_id || !$p->nama_desa) {
                    throw ValidationException::withMessages([
                        'permohonan' => 'Data kecamatan dan nama desa belum lengkap.',
                    ]);
                }

                // Cari Desa atau buat jika belum tersedia.
                $desa = Desa::firstOrCreate(
                    [
                        'kecamatan_id' => $p->kecamatan_id,
                        'nama_desa' => $p->nama_desa,
                    ],
                    [
                        'kode_desa' => $p->kode_desa,
                        'alamat' => $p->alamat_desa,
                        'email_resmi' => $p->email_desa,
                        'no_telepon' => $p->no_telepon_desa,
                        'nama_kepala_desa' => $p->nama_penanggung_jawab,
                    ]
                );

                // Hubungkan permohonan dengan Desa.
                $p->desa_id = $desa->id;

                // Hubungkan akun operator dengan Desa.
                if ($p->pemohon) {
                    $p->pemohon->update([
                        'desa_id' => $desa->id,
                    ]);
                }

                // Periksa apakah domain sudah terdaftar
                // pada permohonan lain.
                $domainSudahAda = Domain::where(
                    'nama_domain',
                    $p->nama_domain_diajukan
                )
                    ->where('permohonan_asal_id', '!=', $p->id)
                    ->exists();

                if ($domainSudahAda) {
                    throw ValidationException::withMessages([
                        'permohonan' => 'Nama domain tersebut sudah terdaftar pada permohonan lain.',
                    ]);
                }

                // Buat domain hanya jika belum pernah dicatat.
                $domain = Domain::firstOrCreate(
                    [
                        'permohonan_asal_id' => $p->id,
                    ],
                    [
                        'desa_id' => $desa->id,
                        'nama_domain' => $p->nama_domain_diajukan,
                        'status_domain' => 'nonaktif',
                        'tanggal_aktif' => null,
                        'masa_berlaku' => null,
                        'keterangan' => 'Domain dibuat otomatis setelah permohonan disetujui. Menunggu aktivasi oleh Admin.',
                    ]
                );

                // 3. Buat draft surat tindak lanjut otomatis.
                // Satu permohonan hanya memiliki satu surat.
                SuratTindakLanjut::firstOrCreate(
                    [
                        'permohonan_id' => $p->id,
                    ],
                    [
                        'domain_id' => $domain->id,
                        'nameserver' => $domain->nameserver,
                        'status' => 'draft',
                    ]
                );
            }


            // 4. Update permohonan.
            $p->update([
                'desa_id' => $p->desa_id,
                'status' => $statusBaru,
                'petugas_id' => $request->user()->id,
                'alasan_keputusan' => $alasan,
                'tanggal_keputusan' => now(),
            ]);


            // 5. Catat riwayat perubahan status.
            RiwayatPermohonan::create([
                'permohonan_id' => $p->id,
                'status_sebelumnya' => $statusSebelumnya,
                'status_sesudahnya' => $p->status,
                'catatan' => $p->alasan_keputusan,
                'diubah_oleh' => auth()->id(),
            ]);


            // 6. Simpan riwayat keputusan Admin.
            RiwayatKeputusan::create([
                'permohonan_id' => $p->id,
                'petugas_id' => $request->user()->id,
                'keputusan' => $statusBaru,
                'alasan' => $alasan,
                'tanggal_keputusan' => now(),
            ]);


            // 7. Buat notifikasi untuk Operator.
            Notifikasi::create([
                'user_id' => $p->pemohon_id,
                'permohonan_id' => $p->id,
                'judul' => "Permohonan {$label}",
                'pesan' => "Permohonan domain {$p->nama_domain_diajukan} berstatus {$label}."
                    . ($alasan ? " Keterangan: {$alasan}" : ''),
            ]);

        });

        return redirect()
            ->route('admin.permohonan.index')
            ->with(
                'sukses',
                "Permohonan {$label} berhasil diproses."
            );
    }


    /*
    |--------------------------------------------------------------------------
    | LIHAT DOKUMEN PERSYARATAN
    |--------------------------------------------------------------------------
    */

    public function lihatDokumen(int $id, int $dokumenId)
    {
        // Pastikan permohonan tersedia.
        $permohonan = PermohonanDomain::findOrFail($id);

        // Pastikan dokumen benar-benar milik permohonan tersebut.
        $dokumen = DokumenPermohonan::where(
            'permohonan_id',
            $permohonan->id
        )->findOrFail($dokumenId);

        // Ambil file dari penyimpanan privat.
        $disk = Storage::disk('local');

        // Pastikan file tersedia.
        abort_unless(
            $disk->exists($dokumen->path_file),
            404,
            'File dokumen tidak ditemukan.'
        );

        $filePath = $disk->path($dokumen->path_file);

        // Periksa MIME type berdasarkan isi file sebenarnya.
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($filePath);

        // Hanya izinkan PDF dan gambar.
        $mimeDiizinkan = [
            'application/pdf',
            'image/jpeg',
            'image/png',
        ];

        abort_unless(
            in_array($mime, $mimeDiizinkan, true),
            415,
            'Format dokumen tidak dapat ditampilkan.'
        );

        return response()->file($filePath, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="' .
                addcslashes(basename($dokumen->nama_file_asli), '"\\') . '"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store, max-age=0',
        ]);
    }
}
