<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kecamatan;
use App\Models\PermohonanDomain;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $f = $this->filters($request);

        $daftar = $this->query($f)->paginate(15)->withQueryString();

        return view('admin.laporan.index', [
            'daftar'     => $daftar,
            'f'          => $f,
            'kecamatans' => Kecamatan::orderBy('nama_kecamatan')->get(),
            'statusMeta' => PermohonanDomain::STATUS_META,
        ]);
    }

    public function hasil(Request $request)
{
    $f = $this->filters($request);

    // Ambil data berdasarkan filter
    $baseQuery = $this->query($f);

    // Data untuk tabel
    $daftar = (clone $baseQuery)
        ->paginate(15)
        ->withQueryString();

    // Hitung total data sesuai filter
    $total = (clone $baseQuery)->count();

    // Hitung jumlah berdasarkan status
    $rekapStatus = [];

    foreach (PermohonanDomain::STATUS_META as $key => $meta) {
        $rekapStatus[$key] = (clone $baseQuery)
            ->where('status', $key)
            ->count();
    }

    return view('admin.laporan.hasil', [
        'daftar'      => $daftar,
        'f'           => $f,
        'total'       => $total,
        'rekapStatus' => $rekapStatus,
        'statusMeta'  => PermohonanDomain::STATUS_META,
        'kecamatans'  => Kecamatan::orderBy('nama_kecamatan')->get(),
    ]);
}

    /** Cetak = tampilkan PDF di tab baru. Dengan ?unduh=1 file langsung diunduh. */
    public function cetak(Request $request)
    {
        $f = $this->filters($request);

        $pdf = Pdf::loadView('admin.laporan.cetak', [
            'rows'        => $this->query($f)->get(),
            'f'           => $f,
            'statusLabel' => $f['status'] ? PermohonanDomain::STATUS_META[$f['status']]['label'] : 'Semua',
            'kecamatan'   => $f['kecamatan'] ? optional(Kecamatan::find($f['kecamatan']))->nama_kecamatan : 'Semua',
            'user'        => $request->user(),
        ])->setPaper('a4', 'portrait');

        $namaFile = 'laporan-permohonan-'.now()->format('Ymd-His').'.pdf';

        return $request->boolean('unduh')
            ? $pdf->download($namaFile)
            : $pdf->stream($namaFile);
    }

    public function excel(Request $request)
    {
        $f = $this->filters($request);
        $rows = $this->query($f)->get();
        $namaFile = 'laporan-permohonan-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8 dengan benar

            fputcsv($out, ['No', 'Nomor Permohonan', 'Desa', 'Kecamatan', 'Nama Domain',
                           'Status', 'Tanggal Pengajuan', 'Tanggal Aktif'], ';');

            foreach ($rows as $i => $p) {
                fputcsv($out, [
                    $i + 1,
                    $this->aman($p->nomor_permohonan),
                    $this->aman($p->desa->nama_desa),
                    $this->aman($p->desa->kecamatan->nama_kecamatan),
                    $this->aman($p->domain?->nama_domain ?? $p->nama_domain_diajukan),
                    $p->statusMeta()['label'],
                    $p->tanggal_pengajuan->format('d/m/Y'),
                    $p->domain?->tanggal_aktif?->format('d/m/Y') ?? '-',
                ], ';');
            }

            fclose($out);
        }, $namaFile, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Validasi dan rapikan filter dari query string. */
    private function filters(Request $request): array
    {
        $data = $request->validate([
            'dari'      => ['nullable', 'date'],
            'sampai'    => ['nullable', 'date', 'after_or_equal:dari'],
            'status'    => ['nullable', Rule::in(array_keys(PermohonanDomain::STATUS_META))],
            'kecamatan' => ['nullable', 'integer', 'exists:kecamatans,id'],
        ], [
            'dari.date'             => 'Periode awal tidak valid.',
            'sampai.date'           => 'Periode akhir tidak valid.',
            'sampai.after_or_equal' => 'Periode akhir tidak boleh lebih awal dari periode awal.',
            'status.in'             => 'Status tidak dikenal.',
            'kecamatan.exists'      => 'Kecamatan tidak ditemukan.',
        ]);

        return [
            'dari'      => $data['dari'] ?? null,
            'sampai'    => $data['sampai'] ?? null,
            'status'    => $data['status'] ?? null,
            'kecamatan' => $data['kecamatan'] ?? null,
        ];
    }

    private function query(array $f)
    {
        return PermohonanDomain::with(['desa.kecamatan', 'domain'])
            ->when($f['dari'],      fn ($q, $v) => $q->whereDate('tanggal_pengajuan', '>=', $v))
            ->when($f['sampai'],    fn ($q, $v) => $q->whereDate('tanggal_pengajuan', '<=', $v))
            ->when($f['status'],    fn ($q, $v) => $q->where('status', $v))
            ->when($f['kecamatan'], fn ($q, $v) => $q->whereHas('desa', fn ($d) => $d->where('kecamatan_id', $v)))
            ->orderByDesc('tanggal_pengajuan');
    }

    /** Cegah teks berawalan = + - @ dibaca sebagai rumus oleh Excel. */
    private function aman(?string $teks): string
    {
        $teks = (string) $teks;

        return preg_match('/^[=+\-@\t\r]/', $teks) ? "'".$teks : $teks;
    }


}