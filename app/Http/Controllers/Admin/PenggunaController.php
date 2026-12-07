<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Desa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PenggunaController extends Controller
{
    private const PERAN = [
        'admin'           => 'Admin',
        'pemerintah_desa' => 'Pemerintah Desa',
        'pimpinan'        => 'Pimpinan',
    ];

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $daftar = User::with('desa')
            ->when($q !== '', fn ($qr) => $qr->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                  ->orWhere('email', 'like', "%{$q}%");
            }))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pengguna.index', [
            'daftar' => $daftar,
            'q'      => $q,
            'peran'  => self::PERAN,
            'desas'  => Desa::with('kecamatan')->orderBy('nama_desa')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        $user = new User();
        $user->forceFill([
            'name'      => $data['name'],
            'email'     => $data['email'],
            'no_hp'     => $data['no_hp'] ?? null,
            'role'      => $data['role'],
            'desa_id'   => $data['role'] === 'pemerintah_desa' ? $data['desa_id'] : null,
            'password'  => Hash::make($data['password']),
            'is_active' => true,
        ])->save();

        return redirect()
            ->route('admin.pengguna.index')
            ->with('sukses', "Pengguna {$user->name} berhasil ditambahkan.");
    }

    public function update(Request $request, User $user)
    {
        $data = $this->validasi($request, $user);

        if ($user->id === $request->user()->id && $data['role'] !== $user->role) {
            return back()->withInput()
                ->withErrors(['role' => 'Anda tidak dapat mengubah peran akun Anda sendiri.']);
        }

        if ($user->role === 'admin' && $data['role'] !== 'admin' && $this->adminAktifLain($user) === 0) {
            return back()->withInput()
                ->withErrors(['role' => 'Admin aktif terakhir tidak dapat diubah perannya.']);
        }

        $isi = [
            'name'    => $data['name'],
            'email'   => $data['email'],
            'no_hp'   => $data['no_hp'] ?? null,
            'role'    => $data['role'],
            'desa_id' => $data['role'] === 'pemerintah_desa' ? $data['desa_id'] : null,
        ];

        if (filled($data['password'] ?? null)) {
            $isi['password'] = Hash::make($data['password']);
        }

        $user->forceFill($isi)->save();

        return redirect()
            ->route('admin.pengguna.index', $request->only('q', 'page'))
            ->with('sukses', "Data pengguna {$user->name} berhasil diperbarui.");
    }

    public function status(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->with('galat', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        if ($user->is_active && $user->role === 'admin' && $this->adminAktifLain($user) === 0) {
            return back()->with('galat', 'Admin aktif terakhir tidak dapat dinonaktifkan.');
        }

        $aktifBaru = ! $user->is_active;
        $user->forceFill(['is_active' => $aktifBaru])->save();

        if (! $aktifBaru) {
            // Keluarkan pengguna dari semua sesi yang sedang aktif
            DB::table('sessions')->where('user_id', $user->id)->delete();
        }

        return back()->with('sukses', 'Akun '.$user->name.' berhasil '.($aktifBaru ? 'diaktifkan.' : 'dinonaktifkan.'));
    }

    private function validasi(Request $request, ?User $user = null): array
    {
        return $request->validate([
            'name'     => ['required', 'string', 'max:150'],
            'email'    => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user?->id)],
            'no_hp'    => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]{6,20}$/'],
            'role'     => ['required', Rule::in(array_keys(self::PERAN))],
            'desa_id'  => ['nullable', 'required_if:role,pemerintah_desa', 'integer', 'exists:desas,id'],
            'password' => $user
                ? ['nullable', 'string', 'min:8', 'confirmed']
                : ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required'        => 'Nama wajib diisi.',
            'name.max'             => 'Nama maksimal 150 karakter.',
            'email.required'       => 'Email wajib diisi.',
            'email.email'          => 'Format email tidak valid.',
            'email.unique'         => 'Email sudah digunakan pengguna lain.',
            'no_hp.regex'          => 'Nomor HP tidak valid (6–20 karakter, hanya angka, +, - dan spasi).',
            'role.required'        => 'Peran wajib dipilih.',
            'role.in'              => 'Peran tidak dikenal.',
            'desa_id.required_if'  => 'Desa wajib dipilih untuk peran Pemerintah Desa.',
            'desa_id.exists'       => 'Desa tidak ditemukan.',
            'password.required'    => 'Kata sandi wajib diisi.',
            'password.min'         => 'Kata sandi minimal 8 karakter.',
            'password.confirmed'   => 'Konfirmasi kata sandi tidak sama.',
        ]);
    }

    private function adminAktifLain(User $user): int
    {
        return User::where('role', 'admin')
            ->where('is_active', true)
            ->where('id', '!=', $user->id)
            ->count();
    }
}