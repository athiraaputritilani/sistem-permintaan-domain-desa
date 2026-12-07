<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoAdminSeeder extends Seeder
{
    public function run(): void
    {
        // DATA CONTOH untuk tampilan. Hapus setelah sistem dipakai sungguhan.
        $data = [
            ['Petugas Verifikasi 1', 'petugas1@diskominfo.test', 'Petugas Verifikasi', true,  now()->subHours(2)],
            ['Petugas Verifikasi 2', 'petugas2@diskominfo.test', 'Petugas Verifikasi', true,  now()->subDay()],
            ['Operator Data',        'operator@diskominfo.test', 'Operator Data',      true,  now()->subDays(2)],
            ['Staf Magang',          'magang@diskominfo.test',   'Staf Pendukung',     false, null],
        ];

        foreach ($data as [$nama, $email, $jabatan, $aktif, $login]) {
            User::unguarded(fn () => User::updateOrCreate(
                ['email' => $email],
                [
                    'name'          => $nama,
                    'password'      => Hash::make('password123'),
                    'role'          => 'admin',
                    'is_active'     => $aktif,
                    'jabatan'       => $jabatan,
                    'no_hp'         => '08xxxxxxxxxx',
                    'last_login_at' => $login?->format('Y-m-d H:i:s'),
                ]
            ));
        }
    }
}