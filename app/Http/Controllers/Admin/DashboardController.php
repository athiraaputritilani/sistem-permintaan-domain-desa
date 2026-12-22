<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PermohonanDomain;

class DashboardController extends Controller
{
    public function index()
    {
        $meta = PermohonanDomain::STATUS_META;

        // Menghitung seluruh permohonan berdasarkan status.
        $total = PermohonanDomain::selectRaw('status, COUNT(*) as jml')
            ->groupBy('status')
            ->pluck('jml', 'status');

        // Menghitung permohonan pada bulan berjalan.
        $bulanIni = PermohonanDomain::whereYear(
                'tanggal_pengajuan',
                now()->year
            )
            ->whereMonth('tanggal_pengajuan', now()->month)
            ->selectRaw('status, COUNT(*) as jml')
            ->groupBy('status')
            ->pluck('jml', 'status');

        // Data kartu statistik.
        $stats = collect([
            ['diajukan', 'blue'],
            ['diverifikasi', 'amber'],
            ['disetujui', 'green'],
            ['ditolak', 'red'],
            ['selesai', 'violet'],
        ])->map(fn ($k) => [
            'label' => $meta[$k[0]]['label'],
            'value' => (int) ($total[$k[0]] ?? 0),
            'note'  => '+'.(int) ($bulanIni[$k[0]] ?? 0).' bln ini',
            'color' => $k[1],
        ])->all();

        // Nama bulan.
        $namaBulan = [
            1 => 'Jan',
            2 => 'Feb',
            3 => 'Mar',
            4 => 'Apr',
            5 => 'Mei',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Agu',
            9 => 'Sep',
            10 => 'Okt',
            11 => 'Nov',
            12 => 'Des',
        ];

        // Rentang enam bulan terakhir, termasuk bulan berjalan.
        $awal = now()->startOfMonth()->subMonths(5);
        $akhir = now()->endOfMonth();

        // Mengambil jumlah permohonan per bulan dalam satu query.
        $jumlahPerBulan = PermohonanDomain::query()
            ->whereBetween('tanggal_pengajuan', [$awal, $akhir])
            ->selectRaw('YEAR(tanggal_pengajuan) as tahun')
            ->selectRaw('MONTH(tanggal_pengajuan) as nomor_bulan')
            ->selectRaw('COUNT(*) as jumlah')
            ->groupByRaw('YEAR(tanggal_pengajuan), MONTH(tanggal_pengajuan)')
            ->get()
            ->keyBy(fn ($item) => $item->tahun.'-'.$item->nomor_bulan);

        // Menyiapkan enam bulan, termasuk bulan yang belum memiliki permohonan.
        $bulan = [];

        for ($i = 0; $i < 6; $i++) {
            $tanggal = $awal->copy()->addMonths($i);

            $key = $tanggal->year.'-'.$tanggal->month;

            $jumlah = $jumlahPerBulan->get($key);

            $bulan[] = [
                $namaBulan[$tanggal->month],
                (int) ($jumlah->jumlah ?? 0),
            ];
        }

        // Nilai maksimum untuk menentukan tinggi batang grafik.
        $maxBulan = max(1, max(array_column($bulan, 1)));

        // Lima permohonan terbaru.
        $terbaru = PermohonanDomain::with('desa')
            ->orderByDesc('tanggal_pengajuan')
            ->limit(5)
            ->get()
            ->map(fn ($p) => [
                'nama'   => $p->desa?->nama_desa ?? 'Desa tidak diketahui',
                'domain' => $p->nama_domain_diajukan,
                'status' => $p->statusMeta()['label'],
                'warna'  => $p->statusMeta()['color'],
            ])
            ->all();

        return view('admin.dashboard', [
            'stats'    => $stats,
            'bulan'    => $bulan,
            'maxBulan' => $maxBulan,
            'terbaru'  => $terbaru,
        ]);
    }
}
