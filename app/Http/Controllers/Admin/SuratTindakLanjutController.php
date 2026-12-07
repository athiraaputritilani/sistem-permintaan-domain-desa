<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SuratTindakLanjut;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SuratTindakLanjutController extends Controller
{
    /**
     * Menampilkan daftar surat tindak lanjut.
     */
    public function index(Request $request)
    {
        $query = SuratTindakLanjut::with([
            'permohonan.desa',
            'domain',
            'penerbit',
        ]);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('nomor_surat', 'like', "%{$cari}%")
                    ->orWhereHas('permohonan', function ($permohonan) use ($cari) {
                        $permohonan->where(
                            'nama_domain_diajukan',
                            'like',
                            "%{$cari}%"
                        )->orWhereHas('desa', function ($desa) use ($cari) {
                            $desa->where('nama_desa', 'like', "%{$cari}%");
                        });
                    });
            });
        }

        $surat = $query->latest()->paginate(10)->withQueryString();

        return view('admin.surat-tindak-lanjut.index', compact('surat'));
    }

    /**
     * Menampilkan detail surat untuk diperiksa Admin.
     */
    public function show(int $id)
    {
        $surat = SuratTindakLanjut::with([
            'permohonan.desa.kecamatan',
            'permohonan.pemohon',
            'domain',
            'penerbit',
        ])->findOrFail($id);

        return view('admin.surat-tindak-lanjut.show', compact('surat'));
    }

    /**
     * Menyimpan perubahan data surat selama masih draft.
     */
    public function update(Request $request, int $id)
    {
        $surat = SuratTindakLanjut::findOrFail($id);

        if ($surat->status !== 'draft') {
            return back()->with(
                'error',
                'Surat yang sudah diterbitkan tidak dapat diubah.'
            );
        }

        $validated = $request->validate([
            'nomor_surat' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('surat_tindak_lanjut', 'nomor_surat')
                    ->ignore($surat->id),
            ],
            'tanggal_surat' => ['nullable', 'date'],
            'tujuan_surat' => ['nullable', 'string', 'max:150'],
            'alamat_tujuan' => ['nullable', 'string'],
            'nomor_surat_referensi' => ['nullable', 'string', 'max:100'],
            'tanggal_surat_referensi' => ['nullable', 'date'],
            'nameserver' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($surat, $validated) {
            $surat->update($validated);

            // Sinkronkan nameserver ke data domain.
            if (array_key_exists('nameserver', $validated)) {
                $surat->domain()->update([
                    'nameserver' => $validated['nameserver'],
                ]);
            }
        });

        return redirect()
            ->route('admin.surat-tindak-lanjut.show', $surat->id)
            ->with('success', 'Draft surat berhasil disimpan.');
    }

    /**
     * Menerbitkan surat setelah data diperiksa Admin.
     */
    public function terbitkan(int $id)
    {
        $surat = SuratTindakLanjut::with([
            'permohonan.desa',
            'domain',
        ])->findOrFail($id);

        if ($surat->status !== 'draft') {
            return back()->with(
                'error',
                'Surat ini sudah pernah diterbitkan.'
            );
        }

        if (
            empty($surat->nomor_surat) ||
            empty($surat->tanggal_surat) ||
            empty($surat->tujuan_surat) ||
            empty($surat->nameserver)
        ) {
            return back()->with(
                'error',
                'Lengkapi nomor surat, tanggal surat, tujuan surat, dan nameserver sebelum menerbitkan.'
            );
        }

        DB::transaction(function () use ($surat) {
            $surat->update([
                'status' => 'terbit',
                'diterbitkan_oleh' => auth()->id(),
                'diterbitkan_pada' => now(),
            ]);
        });

        return redirect()
            ->route('admin.surat-tindak-lanjut.show', $surat->id)
            ->with('success', 'Surat berhasil diterbitkan.');
    }

    /**
     * Menampilkan surat kepada Admin atau Operator Desa pemohon.
     */
    public function akses(int $id)
    {
        $surat = SuratTindakLanjut::with([
            'permohonan.desa.kecamatan',
            'domain',
            'penerbit',
        ])->findOrFail($id);

        $user = auth()->user();

        // Admin dapat mengakses seluruh surat.
        if ($user->role !== 'admin') {
            // Operator hanya dapat mengakses surat milik desanya.
            abort_unless(
                $surat->permohonan &&
                (int) $surat->permohonan->desa_id === (int) $user->desa_id,
                403
            );

            // Operator hanya dapat melihat surat yang sudah terbit.
            abort_unless($surat->status === 'terbit', 403);
        }

        return view('admin.surat-tindak-lanjut.akses', compact('surat'));
    }
}
