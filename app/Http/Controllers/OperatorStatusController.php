<?php

namespace App\Http\Controllers;

use App\Models\PermohonanDomain;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OperatorStatusController extends Controller
{
    public function index(Request $request)
    {
        return $this->tampilkanHalaman($request);
    }

    public function show(Request $request, int $id)
    {
        return $this->tampilkanHalaman($request, $id);
    }

    private function tampilkanHalaman(
        Request $request,
        ?int $detailId = null
    ) {
        $user = $request->user();

        $statusValid = [
            'diajukan',
            'diverifikasi',
            'perlu_revisi',
            'disetujui',
            'selesai',
            'ditolak',
        ];

        $status = $request->query('status');

        if (!in_array($status, $statusValid, true)) {
            $status = null;
        }

        $keyword = trim((string) $request->query('q', ''));

        $query = PermohonanDomain::query()
            ->where('pemohon_id', $user->id)
            ->with(['desa', 'dokumen'])
            ->withCount('dokumen');

        if ($status) {
            $query->where('status', $status);
        }

        if ($keyword !== '') {
            $query->where(function ($q) use ($keyword) {
                $q->where('nama_domain_diajukan', 'like', "%{$keyword}%")
                    ->orWhere('nomor_permohonan', 'like', "%{$keyword}%")
                    ->orWhereHas('desa', function ($desaQuery) use ($keyword) {
                        $desaQuery->where(
                            'nama_desa',
                            'like',
                            "%{$keyword}%"
                        );
                    });
            });
        }

        $permohonans = $query
            ->orderByDesc('tanggal_pengajuan')
            ->paginate(10)
            ->withQueryString();

        if (!$detailId) {
            $detailId = $request->integer('detail') ?: null;
        }

        $selected = null;

        if ($detailId) {
            $selected = PermohonanDomain::with([
                'desa.kecamatan',
                'dokumen',
                'riwayat.diubahOleh',
                'suratTindakLanjut',
            ])
                ->where('pemohon_id', $user->id)
                ->findOrFail($detailId);
        }

        $notifikasiPersetujuan = DB::table('notifikasi')
            ->where('user_id', $user->id)
            ->where('judul', 'Permohonan Disetujui')
            ->where('sudah_dibaca', false)
            ->orderByDesc('created_at')
            ->first();

        $notifikasiDomain = DB::table('notifikasi')
            ->where('user_id', $user->id)
            ->where('sudah_dibaca', false)
            ->whereIn('judul', [
                'Peringatan Masa Berlaku Domain',
                'Domain Telah Kedaluwarsa',
            ])
            ->orderByDesc('created_at')
            ->get();

        return view('operator.status', compact(
            'permohonans',
            'selected',
            'notifikasiPersetujuan',
            'notifikasiDomain',
            'keyword',
            'status'
        ));
    }

    public function tandaiDibaca(Request $request, int $id)
    {
        $notifikasi = DB::table('notifikasi')
            ->where('id', $id)
            ->where('user_id', $request->user()->id)
            ->first();

        abort_unless($notifikasi, 404);

        DB::table('notifikasi')
            ->where('id', $id)
            ->where('user_id', $request->user()->id)
            ->update([
                'sudah_dibaca' => true,
            ]);

        return back()->with(
            'success',
            'Notifikasi berhasil ditandai sudah dibaca.'
        );
    }
}
