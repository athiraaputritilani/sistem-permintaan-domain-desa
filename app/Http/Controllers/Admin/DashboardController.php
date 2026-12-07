<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PermohonanDomain;

class DashboardController extends Controller
{
    public function index()
    {
        $meta = PermohonanDomain::STATUS_META;

        $total = PermohonanDomain::selectRaw('status, COUNT(*) as jml')
            ->groupBy('status')->pluck('jml', 'status');

        $bulanIni = PermohonanDomain::whereYear('tanggal_pengajuan', now()->year)
            ->whereMonth('tanggal_pengajuan', now()->month)
            ->selectRaw('status, COUNT(*) as jml')
            ->groupBy('status')->pluck('jml', 'status');

        $stats = collect([
            ['diajukan', 'blue'], ['diverifikasi', 'amber'], ['disetujui', 'green'],
            ['ditolak', 'red'],   ['selesai', 'violet'],
        ])->map(fn ($k) => [
            'label' => $meta[$k[0]]['label'],
            'value' => (int) ($total[$k[0]] ?? 0),
            'note'  => '+'.(int) ($bulanIni[$k[0]] ?? 0).' bln ini',
            'color' => $k[1],
        ])->all();

        $namaBulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $bulan = [];
        for ($i = 5; $i >= 0; $i--) {
            $d = now()->startOfMonth()->subMonths($i);
            $bulan[] = [
                $namaBulan[$d->month],
                PermohonanDomain::whereYear('tanggal_pengajuan', $d->year)
                    ->whereMonth('tanggal_pengajuan', $d->month)->count(),
            ];
        }

        $terbaru = PermohonanDomain::with('desa')
            ->orderByDesc('tanggal_pengajuan')->limit(5)->get()
            ->map(fn ($p) => [
                'nama'   => $p->desa->nama_desa,
                'domain' => $p->nama_domain_diajukan,
                'status' => $p->statusMeta()['label'],
                'warna'  => $p->statusMeta()['color'],
            ])->all();

        return view('admin.dashboard', [
            'stats'    => $stats,
            'bulan'    => $bulan,
            'maxBulan' => max(1, max(array_column($bulan, 1))),
            'terbaru'  => $terbaru,
        ]);
    }
}