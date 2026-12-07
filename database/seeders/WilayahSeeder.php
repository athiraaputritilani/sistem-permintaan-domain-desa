<?php

namespace Database\Seeders;

use App\Models\Desa;
use App\Models\Kecamatan;
use Illuminate\Database\Seeder;

class WilayahSeeder extends Seeder
{
    public function run(): void
    {
        // DATA CONTOH. Ganti dengan nama kecamatan dan desa yang sebenarnya.
        $wilayah = [
            'Kecamatan A' => ['Desa Contoh 1', 'Desa Contoh 2'],
            'Kecamatan B' => ['Desa Contoh 3', 'Desa Contoh 4'],
            'Kecamatan C' => ['Desa Contoh 5', 'Desa Contoh 6'],
            'Kecamatan D' => ['Desa Contoh 7', 'Desa Contoh 8'],
        ];

        foreach ($wilayah as $namaKecamatan => $daftarDesa) {
            $kecamatan = Kecamatan::firstOrCreate(['nama_kecamatan' => $namaKecamatan]);

            foreach ($daftarDesa as $namaDesa) {
                Desa::firstOrCreate([
                    'kecamatan_id' => $kecamatan->id,
                    'nama_desa'    => $namaDesa,
                ]);
            }
        }
    }
}