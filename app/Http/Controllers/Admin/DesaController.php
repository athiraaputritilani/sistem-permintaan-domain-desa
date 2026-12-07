<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Desa;
use App\Models\Kecamatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DesaController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $daftar = Desa::with([
                'kecamatan',
                'users' => function ($query) {
                    $query->where('role', 'operator')
                        ->orderBy('name');
            },
        ])
        ->withCount(['users', 'permohonan'])
        ->when($q !== '', function ($qr) use ($q) {
            $qr->where(function ($w) use ($q) {
                $w->where('nama_desa', 'like', "%{$q}%")
                    ->orWhere('nama_kepala_desa', 'like', "%{$q}%")
                    ->orWhereHas('kecamatan', function ($k) use ($q) {
                        $k->where('nama_kecamatan', 'like', "%{$q}%");
                    })
                    ->orWhereHas('users', function ($u) use ($q) {
                        $u->where('role', 'operator')
                            ->where(function ($x) use ($q) {
                                $x->where('name', 'like', "%{$q}%")
                                    ->orWhere('email', 'like', "%{$q}%");
                            });
                    });
            });
        })
        ->orderBy(
            Kecamatan::select('nama_kecamatan')
                ->whereColumn('kecamatans.id', 'desas.kecamatan_id')
        )
        ->orderBy('nama_desa')
        ->paginate(10)
        ->withQueryString();

        return view('admin.desa.index', [
            'daftar'     => $daftar,
            'q'          => $q,
            'kecamatans' => Kecamatan::orderBy('nama_kecamatan')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        $desa = DB::transaction(function () use ($data) {
            $kecamatanId = $this->tentukanKecamatan($data);

            return Desa::create($this->isi($data, $kecamatanId));
        });

        return redirect()
            ->route('admin.desa.index')
            ->with('sukses', "Desa {$desa->nama_desa} berhasil ditambahkan.");
    }

    public function update(Request $request, Desa $desa)
    {
        $data = $this->validasi($request);

        // Satu nama desa hanya boleh sekali dalam satu kecamatan
        if ($data['kecamatan_id'] !== 'baru') {
            $ada = Desa::where('kecamatan_id', $data['kecamatan_id'])
                ->where('nama_desa', $data['nama_desa'])
                ->where('id', '!=', $desa->id)
                ->exists();

            if ($ada) {
                return back()->withInput()
                    ->withErrors(['nama_desa' => 'Desa dengan nama itu sudah ada di kecamatan tersebut.']);
            }
        }

        DB::transaction(function () use ($data, $desa) {
            $kecamatanId = $this->tentukanKecamatan($data);
            $desa->update($this->isi($data, $kecamatanId));
        });

        return redirect()
            ->route('admin.desa.index', $request->only('q', 'page'))
            ->with('sukses', "Data desa {$desa->nama_desa} berhasil diperbarui.");
    }

    public function destroy(Desa $desa)
    {
        if ($desa->users()->exists() || $desa->permohonan()->exists()) {
            return back()->with('galat',
                "Desa {$desa->nama_desa} tidak dapat dihapus karena sudah memiliki akun atau permohonan.");
        }

        $nama = $desa->nama_desa;
        $desa->delete();

        return back()->with('sukses', "Desa {$nama} berhasil dihapus.");
    }

    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'kecamatan_id'     => ['required', function ($atribut, $nilai, $gagal) {
                if ($nilai !== 'baru' && ! Kecamatan::whereKey($nilai)->exists()) {
                    $gagal('Kecamatan tidak ditemukan.');
                }
            }],
            'kecamatan_baru'   => ['nullable', 'required_if:kecamatan_id,baru', 'string', 'max:100'],
            'nama_desa'        => ['required', 'string', 'max:150'],
            'kode_desa'        => ['nullable', 'string', 'max:50'],
            'nama_kepala_desa' => ['nullable', 'string', 'max:150'],
            'no_telepon'       => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]{6,20}$/'],
            'email_resmi'      => ['nullable', 'email', 'max:150'],
            'alamat'           => ['nullable', 'string', 'max:500'],
        ], [
            'kecamatan_id.required'      => 'Kecamatan wajib dipilih.',
            'kecamatan_baru.required_if' => 'Nama kecamatan baru wajib diisi.',
            'nama_desa.required'         => 'Nama desa wajib diisi.',
            'nama_desa.max'              => 'Nama desa maksimal 150 karakter.',
            'no_telepon.regex'           => 'Nomor tidak valid (6–20 karakter, hanya angka, +, - dan spasi).',
            'email_resmi.email'          => 'Format email tidak valid.',
            'alamat.max'                 => 'Alamat maksimal 500 karakter.',
        ]);

        return array_map(fn ($v) => is_string($v) ? trim($v) : $v, $data);
    }

    private function tentukanKecamatan(array $data): int
    {
        if ($data['kecamatan_id'] === 'baru') {
            return Kecamatan::firstOrCreate(['nama_kecamatan' => $data['kecamatan_baru']])->id;
        }

        return (int) $data['kecamatan_id'];
    }

    private function isi(array $data, int $kecamatanId): array
    {
        return [
            'kecamatan_id'     => $kecamatanId,
            'nama_desa'        => $data['nama_desa'],
            'kode_desa'        => $data['kode_desa'] ?: null,
            'nama_kepala_desa' => $data['nama_kepala_desa'] ?: null,
            'no_telepon'       => $data['no_telepon'] ?: null,
            'email_resmi'      => $data['email_resmi'] ?: null,
            'alamat'           => $data['alamat'] ?: null,
        ];
    }
}