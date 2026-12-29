<?php

namespace App\Http\Controllers;

use App\Models\PermohonanDomain;
use App\Models\DokumenPermohonan;
use App\Models\RiwayatPermohonan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class OperatorPermohonanController extends Controller
{
    private array $jenisDokumen = [
        'surat_permohonan',
        'surat_kuasa',
        'surat_penunjukan',
        'ktp_kepala_desa',
        'sk_kepala_desa',
        'sk_aparat_desa',
    ];

    private function aturanDomain(): array
    {
        return [
            'required',
            'string',
            'max:253',
            'regex:/^[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.desa\.id$/i',
        ];
    }

    private function aturanBerkas(bool $wajib): array
    {
        return [
            $wajib ? 'required' : 'nullable',
            'file',
            'mimes:pdf,jpg,jpeg,png',
            'max:10240',
        ];
    }

    // ==================================================
    // PENGAJUAN PERTAMA
    // ==================================================

    public function store(Request $request)
    {
        $user = $request->user();
        $desa = $user->desa;

        if (!$desa) {
            return back()->withInput()->with(
                'error',
                'Akun operator belum terhubung dengan data desa.'
            );
        }

        $rules = [
            'nama_domain' => $this->aturanDomain(),

            'nama_penanggung_jawab' => [
                'required', 'string', 'max:150'
            ],

            'kontak_penanggung_jawab' => [
                'required', 'string', 'max:100'
            ],
        ];

        foreach ($this->jenisDokumen as $jenis) {
            $rules[$jenis] = $this->aturanBerkas(true);
        }

        $validated = $request->validate($rules, [
            'nama_domain.required' => 'Nama domain wajib diisi.',
            'nama_domain.regex' => 'Format domain harus seperti gumanti.desa.id.',
            '*.required' => 'Semua dokumen persyaratan wajib dilampirkan.',
            '*.mimes' => 'Berkas harus PDF, JPG, JPEG, atau PNG.',
            '*.max' => 'Ukuran maksimal setiap berkas adalah 2 MB.',
            'surat_permohonan' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'surat_kuasa' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'surat_penunjukan' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'ktp_kepala_desa' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'sk_kepala_desa' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'sk_aparat_desa' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $paths = [];

        try {
            DB::transaction(function () use (
                $request,
                $user,
                $desa,
                $validated,
                &$paths
            ) {
                $permohonan = PermohonanDomain::create([
                    'nomor_permohonan' => PermohonanDomain::buatNomor(),

                    'desa_id' => $desa->id,
                    'kecamatan_id' => $desa->kecamatan_id,

                    'nama_desa' => $desa->nama_desa,
                    'kode_desa' => $desa->kode_desa,
                    'alamat_desa' => $desa->alamat,
                    'email_desa' => $desa->email_resmi,
                    'no_telepon_desa' => $desa->no_telepon,

                    'pemohon_id' => $user->id,

                    'nama_domain_diajukan' => strtolower(
                        trim($validated['nama_domain'])
                    ),

                    'nama_penanggung_jawab' =>
                        $validated['nama_penanggung_jawab'],

                    'kontak_penanggung_jawab' =>
                        $validated['kontak_penanggung_jawab'],

                    'status' => 'diajukan',
                    'jumlah_pengiriman' => 1,
                    'tanggal_pengajuan' => now(),
                ]);

                foreach ($this->jenisDokumen as $jenis) {
                    $file = $request->file($jenis);

                    $path = $file->store(
                        'permohonan/' . $permohonan->id,
                        'local'
                    );

                    if (!$path) {
                        throw new \RuntimeException(
                            'Gagal menyimpan ' . $jenis
                        );
                    }

                    $paths[] = $path;

                    DokumenPermohonan::create([
                        'permohonan_id' => $permohonan->id,
                        'jenis_dokumen' => $jenis,
                        'nama_file_asli' => mb_substr(
                            $file->getClientOriginalName(),
                            0,
                            255
                        ),
                        'path_file' => $path,
                        'mime_type' => $file->getMimeType()
                            ?: 'application/octet-stream',
                        'ukuran_byte' => $file->getSize(),
                        'uploaded_by' => $user->id,
                    ]);
                }

                RiwayatPermohonan::create([
                    'permohonan_id' => $permohonan->id,
                    'status_sebelumnya' => null,
                    'status_sesudahnya' => 'diajukan',
                    'catatan' => 'Permohonan pertama kali dikirim oleh operator.',
                    'diubah_oleh' => $user->id,
                ]);
            });

        } catch (\Throwable $e) {
            Storage::disk('local')->delete($paths);
            report($e);

            return back()->withInput()->with(
                'error',
                'Pengajuan gagal disimpan. Silakan periksa kembali data dan dokumen.'
            );
        }

        return redirect()
            ->route('operator.status')
            ->with('pengajuan_terkirim', true);

        $request->validate([
    'surat_permohonan' => [
        'required',
        'file',
        'mimes:pdf,jpg,jpeg,png',
        'max:5120',
    ],

    'surat_kuasa' => [
        'required',
        'file',
        'mimes:pdf,jpg,jpeg,png',
        'max:5120',
    ],

    'surat_pengelola' => [
        'required',
        'file',
        'mimes:pdf,jpg,jpeg,png',
        'max:5120',
    ],

    'ktp_kades' => [
        'required',
        'file',
        'mimes:pdf,jpg,jpeg,png',
        'max:5120',
    ],

    'sk_kades' => [
        'required',
        'file',
        'mimes:pdf,jpg,jpeg,png',
        'max:5120',
    ],

    'sk_aparat' => [
        'required',
        'file',
        'mimes:pdf,jpg,jpeg,png',
        'max:5120',
    ],
], [
    '*.max' => 'Ukuran setiap dokumen maksimal 5 MB.',
    '*.mimes' => 'Format dokumen harus PDF, JPG, JPEG, atau PNG.',
]);
    }


    // ==================================================
    // MENAMPILKAN FORM PERBAIKAN
    // ==================================================

    public function editRevision(Request $request, int $id)
    {
        $permohonan = PermohonanDomain::with('dokumen')
            ->where('pemohon_id', $request->user()->id)
            ->findOrFail($id);

        abort_unless($permohonan->status === 'perlu_revisi', 403);

        $dokumenByJenis = $permohonan->dokumen->keyBy('jenis_dokumen');

        return view('operator.permohonan.revisi', compact(
            'permohonan',
            'dokumenByJenis'
        ));
    }


    // ==================================================
    // PROSES KIRIM ULANG SETELAH PERBAIKAN
    // ==================================================

    public function resubmitRevision(Request $request, int $id)
    {
        $user = $request->user();

        $permohonan = PermohonanDomain::with('dokumen')
            ->where('pemohon_id', $user->id)
            ->findOrFail($id);

        abort_unless($permohonan->status === 'perlu_revisi', 403);

        $rules = [
            'nama_domain' => $this->aturanDomain(),

            'nama_penanggung_jawab' => [
                'required', 'string', 'max:150'
            ],

            'kontak_penanggung_jawab' => [
                'required', 'string', 'max:100'
            ],
        ];

        // Dokumen yang tidak diganti tetap menggunakan berkas lama
        foreach ($this->jenisDokumen as $jenis) {
            $rules[$jenis] = $this->aturanBerkas(false);
        }

        $validated = $request->validate($rules);

        $newPaths = [];
        $oldPaths = [];

        try {
            DB::transaction(function () use (
                $request,
                $user,
                $permohonan,
                $validated,
                &$newPaths,
                &$oldPaths
            ) {
                $statusSebelumnya = $permohonan->status;

                $permohonan->update([
                    'nama_domain_diajukan' => strtolower(
                        trim($validated['nama_domain'])
                    ),
                    'nama_penanggung_jawab' =>
                        $validated['nama_penanggung_jawab'],
                    'kontak_penanggung_jawab' =>
                        $validated['kontak_penanggung_jawab'],

                    'status' => 'diajukan',
                    'jumlah_pengiriman' =>
                        ((int) $permohonan->jumlah_pengiriman) + 1,
                    'tanggal_pengajuan' => now(),
                    'tanggal_keputusan' => null,
                    'alasan_keputusan' => null,
                ]);

                foreach ($this->jenisDokumen as $jenis) {
                    if (!$request->hasFile($jenis)) {
                        continue;
                    }

                    $file = $request->file($jenis);

                    $path = $file->store(
                        'permohonan/' . $permohonan->id,
                        'local'
                    );

                    if (!$path) {
                        throw new \RuntimeException(
                            'Gagal menyimpan dokumen ' . $jenis
                        );
                    }

                    $newPaths[] = $path;

                    $dokumenLama = DokumenPermohonan::where(
                        'permohonan_id',
                        $permohonan->id
                    )
                        ->where('jenis_dokumen', $jenis)
                        ->first();

                    $dataDokumen = [
                        'permohonan_id' => $permohonan->id,
                        'jenis_dokumen' => $jenis,
                        'nama_file_asli' => mb_substr(
                            $file->getClientOriginalName(),
                            0,
                            255
                        ),
                        'path_file' => $path,
                        'mime_type' => $file->getMimeType()
                            ?: 'application/octet-stream',
                        'ukuran_byte' => $file->getSize(),
                        'uploaded_by' => $user->id,
                    ];

                    if ($dokumenLama) {
                        $oldPaths[] = $dokumenLama->path_file;
                        $dokumenLama->update($dataDokumen);
                    } else {
                        DokumenPermohonan::create($dataDokumen);
                    }
                }

                RiwayatPermohonan::create([
                    'permohonan_id' => $permohonan->id,
                    'status_sebelumnya' => $statusSebelumnya,
                    'status_sesudahnya' => 'diajukan',
                    'catatan' => 'Operator memperbaiki dan mengirim ulang permohonan.',
                    'diubah_oleh' => $user->id,
                ]);
            });

            // Hapus file lama setelah transaksi berhasil
            Storage::disk('local')->delete($oldPaths);

        } catch (\Throwable $e) {
            Storage::disk('local')->delete($newPaths);

            report($e);

            return back()
                ->withInput()
                ->with('error', 'Perbaikan gagal disimpan. Silakan coba kembali.');
        }

        return redirect()
            ->route('operator.status')
            ->with('success', 'Perbaikan berhasil dikirim ulang dan menunggu verifikasi Admin.');
    }
}
