<?php

namespace Database\Seeders;

use App\Models\Desa;
use App\Models\Domain;
use App\Models\DokumenPermohonan;
use App\Models\PermohonanDomain;
use App\Models\RiwayatKeputusan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoPermohonanSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        if (! $admin) {
            throw new \RuntimeException('Belum ada akun admin. Daftar dulu lewat halaman /daftar.');
        }

        $desas = Desa::orderBy('id')->get();
        if ($desas->isEmpty()) {
            throw new \RuntimeException('Data desa kosong. Jalankan WilayahSeeder dulu.');
        }

        if (PermohonanDomain::exists()) {
            $this->command->warn('Data permohonan sudah ada, seeder dilewati.');
            return;
        }

        // [status, berapa hari yang lalu diajukan]
        $skenario = [
            ['diajukan', 3], ['diverifikasi', 5], ['perlu_revisi', 8], ['disetujui', 40],
            ['selesai', 70], ['ditolak', 100], ['diajukan', 1], ['diverifikasi', 2],
        ];

        foreach ($desas->take(count($skenario)) as $i => $desa) {
            [$status, $hariLalu] = $skenario[$i];
            $n = $i + 1;

            $operator = User::unguarded(fn () => User::updateOrCreate(
                ['email' => "operator{$n}@desa.test"],
                [
                    'name'      => "Operator Desa Contoh {$n}",
                    'password'  => Hash::make('password123'),
                    'role'      => 'pemerintah_desa',
                    'is_active' => true,
                    'desa_id'   => $desa->id,
                ]
            ));

            $tanggal = now()->subDays($hariLalu);
            $sudahDiputus = ! in_array($status, ['diajukan', 'diverifikasi']);

            $p = PermohonanDomain::create([
                'nomor_permohonan'        => 'PD-'.$tanggal->format('Ymd').'-'.str_pad((string) $n, 4, '0', STR_PAD_LEFT),
                'desa_id'                 => $desa->id,
                'pemohon_id'              => $operator->id,
                'petugas_id'              => ($status === 'diajukan') ? null : $admin->id,
                'nama_domain_diajukan'    => "desa-contoh{$n}.go.id",
                'nama_penanggung_jawab'   => "Nama Operator Desa {$n}",
                'kontak_penanggung_jawab' => '08xxxxxxxxxx',
                'status'                  => $status,
                'alasan_keputusan'        => match ($status) {
                    'perlu_revisi' => 'Berkas persyaratan belum lengkap. Mohon unggah ulang.',
                    'ditolak'      => 'Nama domain tidak sesuai ketentuan.',
                    default        => null,
                },
                'jumlah_pengiriman'       => 1,
                'tanggal_pengajuan'       => $tanggal,
                'tanggal_keputusan'       => $sudahDiputus ? $tanggal->copy()->addDays(2) : null,
            ]);

            foreach ([
                ['surat_permohonan',  'Surat permohonan.pdf'],
                ['dokumen_pendukung', 'Dokumen pendukung 1.pdf'],
                ['dokumen_pendukung', 'Dokumen pendukung 2.pdf'],
            ] as $k => [$jenis, $nama]) {
                DokumenPermohonan::create([
                    'permohonan_id'  => $p->id,
                    'jenis_dokumen'  => $jenis,
                    'nama_file_asli' => $nama,
                    'path_file'      => "permohonan/{$p->id}/berkas-".($k + 1).'.pdf', // file belum ada (demo)
                    'mime_type'      => 'application/pdf',
                    'ukuran_byte'    => 120000,
                    'uploaded_by'    => $operator->id,
                ]);
            }

            if ($sudahDiputus) {
                RiwayatKeputusan::create([
                    'permohonan_id'     => $p->id,
                    'petugas_id'        => $admin->id,
                    'keputusan'         => in_array($status, ['disetujui', 'selesai']) ? 'disetujui' : $status,
                    'alasan'            => $p->alasan_keputusan,
                    'tanggal_keputusan' => $p->tanggal_keputusan,
                ]);
            }

            if ($status === 'selesai') {
                Domain::create([
                    'desa_id'            => $desa->id,
                    'permohonan_asal_id' => $p->id,
                    'nama_domain'        => $p->nama_domain_diajukan,
                    'status_domain'      => 'aktif',
                    'tanggal_aktif'      => $p->tanggal_keputusan,
                    'masa_berlaku'       => $p->tanggal_keputusan->copy()->addYear(),
                ]);
            }
        }
    }
}