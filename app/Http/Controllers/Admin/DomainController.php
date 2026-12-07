<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Domain;
use App\Models\PermohonanDomain;
use App\Models\RiwayatDomain;
use App\Models\RiwayatPermohonan;
use App\Services\DomainMonitoringService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DomainController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DATA DOMAIN
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $daftar = Domain::with('desa')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($where) use ($q) {
                    $where->where('nama_domain', 'like', "%{$q}%")
                        ->orWhereHas('desa', function ($desa) use ($q) {
                            $desa->where('nama_desa', 'like', "%{$q}%");
                        });
                });
            })
            ->orderByDesc('tanggal_aktif')
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.domain.index', compact('daftar', 'q'));
    }


    /*
    |--------------------------------------------------------------------------
    | UBAH STATUS DOMAIN
    |--------------------------------------------------------------------------
    */

    public function updateStatus(Request $request, Domain $domain)
    {
        $data = $request->validate([
            'status_domain' => [
                'required',
                Rule::in(['aktif', 'nonaktif']),
            ],

            'tanggal_aktif' => [
                Rule::requiredIf(
                    $request->input('status_domain') === 'aktif'
                ),
                'nullable',
                'date',
            ],

            'masa_berlaku' => [
                Rule::requiredIf(
                    $request->input('status_domain') === 'aktif'
                ),
                'nullable',
                'date',
                'after:tanggal_aktif',
            ],

            'keterangan' => [
                'nullable',
                'string',
                'max:500',
            ],
        ], [
            'status_domain.required' => 'Pilih status domain.',
            'status_domain.in' => 'Status domain tidak valid.',
            'tanggal_aktif.required' => 'Tanggal aktif wajib diisi.',
            'tanggal_aktif.date' => 'Tanggal aktif tidak valid.',
            'masa_berlaku.required' => 'Masa berlaku wajib diisi.',
            'masa_berlaku.date' => 'Masa berlaku tidak valid.',
            'masa_berlaku.after' => 'Masa berlaku harus setelah tanggal aktif.',
        ]);

        DB::transaction(function () use ($domain, $data, $request) {

            // Ambil dan kunci data domain selama transaksi
            $domain = Domain::lockForUpdate()
                ->findOrFail($domain->id);

            $statusSebelumnya = $domain->status_domain;
            $statusBaru = $data['status_domain'];

            // Perbarui status domain
            $domain->status_domain = $statusBaru;

            // Jika domain aktif, simpan tanggal aktivasi
            if ($statusBaru === 'aktif') {
                $domain->tanggal_aktif = $data['tanggal_aktif'];
                $domain->masa_berlaku = $data['masa_berlaku'];
            }

            if (array_key_exists('keterangan', $data)) {
                $domain->keterangan = $data['keterangan'];
            }

            $domain->save();


            // ==========================================
            // 1. SIMPAN RIWAYAT PERUBAHAN DOMAIN
            // ==========================================

            if ($statusSebelumnya !== $statusBaru) {

                RiwayatDomain::create([
                    'domain_id' => $domain->id,
                    'permohonan_id' => $domain->permohonan_asal_id,
                    'status_sebelumnya' => $statusSebelumnya,
                    'status_sesudahnya' => $statusBaru,
                    'jenis_perubahan' => $statusBaru === 'aktif'
                        ? 'aktivasi'
                        : 'nonaktif',
                    'catatan' => $data['keterangan']
                        ?? 'Status domain diubah oleh Admin.',
                    'diubah_oleh' => $request->user()->id,
                ]);
            }


            // ==========================================
            // 2. SINKRONISASI STATUS PERMOHONAN
            // ==========================================

            if ($statusBaru === 'aktif') {

                // Ambil permohonan asal domain
                $permohonan = PermohonanDomain::whereKey(
                    $domain->permohonan_asal_id
                )
                    ->lockForUpdate()
                    ->first();

                // Jika permohonan masih Disetujui,
                // ubah menjadi Selesai.
                if ($permohonan && $permohonan->status === 'disetujui') {

                    $statusPermohonanSebelumnya = $permohonan->status;

                    $permohonan->update([
                        'status' => 'selesai',
                    ]);

                    // Simpan riwayat perubahan status permohonan
                    RiwayatPermohonan::create([
                        'permohonan_id' => $permohonan->id,
                        'status_sebelumnya' => $statusPermohonanSebelumnya,
                        'status_sesudahnya' => 'selesai',
                        'catatan' => 'Domain '
                            . $domain->nama_domain
                            . ' berhasil diaktifkan oleh Admin. '
                            . 'Permohonan dinyatakan selesai.',
                        'diubah_oleh' => $request->user()->id,
                    ]);
                }
            }

        });

        $pesan = $data['status_domain'] === 'aktif'
            ? 'Domain berhasil diaktifkan. Status permohonan telah disinkronkan jika masih Disetujui.'
            : 'Domain berhasil dinonaktifkan.';

        return redirect()
            ->route('admin.domain.index')
            ->with('sukses', $pesan);
    }


    /*
    |--------------------------------------------------------------------------
    | MONITORING MANUAL DOMAIN
    |--------------------------------------------------------------------------
    */

    public function monitor(
        Domain $domain,
        DomainMonitoringService $monitoring
    ) {
        // Domain nonaktif tidak boleh dimonitor
        if ($domain->status_domain !== 'aktif') {
            return redirect()
                ->route('admin.domain.index')
                ->with('sukses', 'Domain nonaktif tidak dapat dimonitor.');
        }

        $hasil = $monitoring->monitorDomain(
            $domain,
            auth()->id()
        );

        $pesan = match ($hasil) {
            'peringatan_3_bulan' =>
                'Peringatan masa berlaku domain berhasil diproses.',

            'kedaluwarsa' =>
                'Domain telah kedaluwarsa. Notifikasi tindak lanjut telah dikirim.',

            'tanggal_tidak_tersedia' =>
                'Tanggal masa berlaku domain belum diatur.',

            default =>
                'Monitoring selesai. Domain masih aktif.',
        };

        return redirect()
            ->route('admin.domain.index')
            ->with('sukses', $pesan);
    }


    /*
    |--------------------------------------------------------------------------
    | RIWAYAT MONITORING DOMAIN
    |--------------------------------------------------------------------------
    */

    public function monitoring(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $status = $request->query('status', '');

        $statusValid = [
            'aktif',
            'peringatan_3_bulan',
            'kedaluwarsa',
            'tanggal_tidak_tersedia',
        ];

        $daftar = DB::table('monitoring_domain')
            ->join(
                'domains',
                'monitoring_domain.domain_id',
                '=',
                'domains.id'
            )
            ->join(
                'desas',
                'domains.desa_id',
                '=',
                'desas.id'
            )
            ->leftJoin(
                'users',
                'monitoring_domain.pemeriksa_id',
                '=',
                'users.id'
            )
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($where) use ($q) {
                    $where->where('domains.nama_domain', 'like', "%{$q}%")
                        ->orWhere('desas.nama_desa', 'like', "%{$q}%")
                        ->orWhere('users.name', 'like', "%{$q}%");
                });
            })
            ->when(
                in_array($status, $statusValid, true),
                function ($query) use ($status) {
                    $query->where(
                        'monitoring_domain.status_hasil',
                        $status
                    );
                }
            )
            ->select([
                'monitoring_domain.id',
                'monitoring_domain.domain_id',
                'monitoring_domain.tanggal_monitoring',
                'monitoring_domain.status_hasil',
                'monitoring_domain.keterangan',
                'domains.nama_domain',
                'domains.masa_berlaku',
                'desas.nama_desa',
                'users.name as nama_pemeriksa',
            ])
            ->orderByDesc('monitoring_domain.tanggal_monitoring')
            ->paginate(10)
            ->withQueryString();

        return view('admin.domain.monitoring', compact(
            'daftar',
            'q',
            'status'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | CETAK LAPORAN MONITORING DOMAIN
    |--------------------------------------------------------------------------
    */
    public function cetakMonitoring(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $status = $request->query('status', '');

        $statusValid = [
            'aktif',
            'peringatan_3_bulan',
            'kedaluwarsa',
            'tanggal_tidak_tersedia',
        ];

        $daftar = DB::table('monitoring_domain')
            ->join(
                'domains',
                'monitoring_domain.domain_id',
                '=',
                'domains.id'
            )
            ->join(
                'desas',
                'domains.desa_id',
                '=',
                'desas.id'
            )
            ->leftJoin(
                'users',
                'monitoring_domain.pemeriksa_id',
                '=',
                'users.id'
            )
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($where) use ($q) {
                    $where->where('domains.nama_domain', 'like', "%{$q}%")
                        ->orWhere('desas.nama_desa', 'like', "%{$q}%")
                        ->orWhere('users.name', 'like', "%{$q}%");
                });
            })
            ->when(
                in_array($status, $statusValid, true),
                function ($query) use ($status) {
                    $query->where(
                        'monitoring_domain.status_hasil',
                        $status
                    );
                }
            )
            ->select([
                'monitoring_domain.id',
                'monitoring_domain.tanggal_monitoring',
                'monitoring_domain.status_hasil',
                'monitoring_domain.keterangan',
                'domains.nama_domain',
                'domains.masa_berlaku',
                'desas.nama_desa',
                'users.name as nama_pemeriksa',
            ])
            ->orderByDesc('monitoring_domain.tanggal_monitoring')
            ->get();

        return view('admin.domain.monitoring-cetak', compact(
            'daftar',
            'q',
            'status'
        ));
    }

}
