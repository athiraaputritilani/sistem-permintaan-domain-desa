<?php

namespace App\Services;

use App\Models\Domain;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DomainMonitoringService
{
    public function monitorDomain(
        Domain $domain,
        int $pemeriksaId
    ): string {
        return DB::transaction(function () use ($domain, $pemeriksaId) {

            $domain = Domain::whereKey($domain->id)
                ->lockForUpdate()
                ->firstOrFail();

            $today = Carbon::today();

            // 1. Periksa apakah tanggal masa berlaku tersedia
            if (!$domain->masa_berlaku) {

                $statusHasil = 'tanggal_tidak_tersedia';

                if (!$this->sudahDimonitorHariIni(
                    $domain,
                    $statusHasil
                )) {
                    $this->catatMonitoring(
                        $domain,
                        $pemeriksaId,
                        $statusHasil,
                        'Tanggal masa berlaku domain belum diatur.'
                    );
                }

                return $statusHasil;
            }

            $masaBerlaku = Carbon::parse($domain->masa_berlaku)
                ->startOfDay();

            $tanggalAkhir = $masaBerlaku->format('Y-m-d');

            $keteranganPeriode = 'Masa berlaku: ' . $tanggalAkhir;

            // 2. DOMAIN SUDAH KEDALUWARSA
            if ($today->greaterThan($masaBerlaku)) {

                $statusHasil = 'kedaluwarsa';

                if ($this->sudahDicatatUntukPeriode(
                    $domain,
                    $statusHasil,
                    $keteranganPeriode
                )) {
                    return $statusHasil;
                }

                $domain->update([
                    'status_domain' => 'kedaluwarsa',
                ]);

                $this->catatMonitoring(
                    $domain,
                    $pemeriksaId,
                    $statusHasil,
                    $keteranganPeriode
                );

                // Kirim notifikasi kepada seluruh operator desa
                $pesanOperator =
                    "Domain {$domain->nama_domain} telah melewati "
                    . "masa berlaku pada {$masaBerlaku->format('d/m/Y')}. "
                    . "Segera hubungi Petugas Diskominfo Kabupaten "
                    . "Indragiri Hulu untuk proses aktivasi ulang "
                    . "dan lengkapi dokumen persyaratan.";

                $this->kirimKeOperator(
                    $domain,
                    'Domain Telah Kedaluwarsa',
                    $pesanOperator
                );

                // Kirim notifikasi kepada Admin
                $pesanAdmin =
                    "Domain {$domain->nama_domain} telah melewati "
                    . "masa berlaku. Silakan lakukan pemeriksaan "
                    . "dan tindak lanjut maintenance atau aktivasi ulang.";

                $this->kirimKeAdmin(
                    $domain,
                    'Domain Kedaluwarsa',
                    $pesanAdmin
                );

                return $statusHasil;
            }

            // 3. PERINGATAN 3 BULAN SEBELUM KEDALUWARSA
            $batasPeringatan = $masaBerlaku->copy()
                ->subMonthsNoOverflow(3);

            if ($today->greaterThanOrEqualTo($batasPeringatan)) {

                $statusHasil = 'peringatan_3_bulan';

                // Cegah notifikasi berulang untuk periode yang sama
                if ($this->sudahDicatatUntukPeriode(
                    $domain,
                    $statusHasil,
                    $keteranganPeriode
                )) {
                    return $statusHasil;
                }

                $this->catatMonitoring(
                    $domain,
                    $pemeriksaId,
                    $statusHasil,
                    $keteranganPeriode
                );

                $pesan =
                    "Peringatan! Masa aktif domain "
                    . "{$domain->nama_domain} akan berakhir pada "
                    . "{$masaBerlaku->format('d/m/Y')}. "
                    . "Sisa masa aktif domain telah memasuki "
                    . "periode 3 bulan atau kurang. Segera lakukan "
                    . "aktivasi ulang melalui Petugas Diskominfo "
                    . "Kabupaten Indragiri Hulu dengan melengkapi "
                    . "dokumen persyaratan yang ditentukan.";

                $this->kirimKeOperator(
                    $domain,
                    'Peringatan Masa Berlaku Domain',
                    $pesan
                );

                return $statusHasil;
            }

            // 4. DOMAIN MASIH AKTIF
            $statusHasil = 'aktif';

            if ($domain->status_domain !== 'aktif') {
                $domain->update([
                    'status_domain' => 'aktif',
                ]);
            }

            // Catat monitoring maksimal satu kali per hari
            if (!$this->sudahDimonitorHariIni(
                $domain,
                $statusHasil
            )) {
                $this->catatMonitoring(
                    $domain,
                    $pemeriksaId,
                    $statusHasil,
                    $keteranganPeriode
                );
            }

            return $statusHasil;
        });
    }

    // ==================================================
    // CEK MONITORING BERDASARKAN PERIODE
    // ==================================================

    private function sudahDicatatUntukPeriode(
        Domain $domain,
        string $status,
        string $keterangan
    ): bool {
        return DB::table('monitoring_domain')
            ->where('domain_id', $domain->id)
            ->where('status_hasil', $status)
            ->where('keterangan', $keterangan)
            ->exists();
    }

    // ==================================================
    // CEK MONITORING HARI INI
    // ==================================================

    private function sudahDimonitorHariIni(
        Domain $domain,
        string $status
    ): bool {
        return DB::table('monitoring_domain')
            ->where('domain_id', $domain->id)
            ->where('status_hasil', $status)
            ->whereDate('tanggal_monitoring', Carbon::today())
            ->exists();
    }

    // ==================================================
    // SIMPAN RIWAYAT MONITORING
    // ==================================================

    private function catatMonitoring(
        Domain $domain,
        int $pemeriksaId,
        string $status,
        string $keterangan
    ): void {
        DB::table('monitoring_domain')->insert([
            'domain_id' => $domain->id,
            'tanggal_monitoring' => now(),
            'status_hasil' => $status,
            'keterangan' => $keterangan,
            'pemeriksa_id' => $pemeriksaId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    // ==================================================
    // KIRIM NOTIFIKASI KEPADA OPERATOR DESA
    // ==================================================

    private function kirimKeOperator(
        Domain $domain,
        string $judul,
        string $pesan
    ): void {
        $operator = User::where('role', 'operator')
            ->where('desa_id', $domain->desa_id)
            ->get();

        foreach ($operator as $user) {
            $this->simpanNotifikasi(
                $user->id,
                $domain,
                $judul,
                $pesan
            );
        }
    }

    // ==================================================
    // KIRIM NOTIFIKASI KEPADA ADMIN
    // ==================================================

    private function kirimKeAdmin(
        Domain $domain,
        string $judul,
        string $pesan
    ): void {
        $admins = User::where('role', 'admin')->get();

        foreach ($admins as $admin) {
            $this->simpanNotifikasi(
                $admin->id,
                $domain,
                $judul,
                $pesan
            );
        }
    }

    // ==================================================
    // SIMPAN NOTIFIKASI KE DATABASE
    // ==================================================

    private function simpanNotifikasi(
        int $userId,
        Domain $domain,
        string $judul,
        string $pesan
    ): void {
        DB::table('notifikasi')->insert([
            'user_id' => $userId,
            'permohonan_id' => $domain->permohonan_asal_id,
            'judul' => $judul,
            'pesan' => $pesan,
            'sudah_dibaca' => false,
            'created_at' => now(),
        ]);
    }
}
