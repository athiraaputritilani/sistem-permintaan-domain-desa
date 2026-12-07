<?php

namespace App\Http\Controllers;

use App\Models\PermohonanDomain;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OperatorDashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $query = PermohonanDomain::where('pemohon_id', $user->id);

        $totalDiajukan = (clone $query)
            ->where('status', 'diajukan')
            ->count();

        $totalDiverifikasi = (clone $query)
            ->where('status', 'diverifikasi')
            ->count();

        $totalDisetujui = (clone $query)
            ->where('status', 'disetujui')
            ->count();

        $totalSelesai = (clone $query)
            ->where('status', 'selesai')
            ->count();

        $permohonanTerakhir = (clone $query)
            ->latest()
            ->first();

        $urutanStatus = [
            'diajukan' => 1,
            'diverifikasi' => 2,
            'perlu_revisi' => 2,
            'disetujui' => 3,
            'selesai' => 4,
            'ditolak' => 0,
        ];

        $progressAktif = $permohonanTerakhir
            ? ($urutanStatus[$permohonanTerakhir->status] ?? 1)
            : 0;

        // Ambil notifikasi monitoring domain yang belum dibaca
        $notifikasiDomain = DB::table('notifikasi')
            ->where('user_id', $user->id)
            ->where('sudah_dibaca', false)
            ->whereIn('judul', [
                'Peringatan Masa Berlaku Domain',
                'Domain Telah Kedaluwarsa',
            ])
            ->orderByDesc('created_at')
            ->get();

        $jumlahNotifikasiDomain = $notifikasiDomain->count();

        return view('operator.dashboard', compact(
            'user',
            'totalDiajukan',
            'totalDiverifikasi',
            'totalDisetujui',
            'totalSelesai',
            'permohonanTerakhir',
            'progressAktif',
            'notifikasiDomain',
            'jumlahNotifikasiDomain'
        ));
    }
}
