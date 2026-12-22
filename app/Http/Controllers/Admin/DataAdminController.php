<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class DataAdminController extends Controller
{
    private const JABATAN = [
        'Administrator Utama',
        'Petugas Verifikasi',
        'Operator Data',
        'Staf Pendukung',
    ];

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $status = $request->query('status');
        if (! in_array($status, ['aktif', 'nonaktif'], true)) {
            $status = null;
        }

        $ringkas = [
            'total'    => User::where('role', 'admin')->count(),
            'aktif'    => User::where('role', 'admin')->where('is_active', true)->count(),
            'nonaktif' => User::where('role', 'admin')->where('is_active', false)->count(),
        ];

        $daftar = User::where('role', 'admin')
            ->when($status, fn ($qr, $s) => $qr->where('is_active', $s === 'aktif'))
            ->when($q !== '', fn ($qr) => $qr->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                  ->orWhere('email', 'like', "%{$q}%");
            }))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.dataadmin.index', [
            'daftar'  => $daftar,
            'q'       => $q,
            'status'  => $status,
            'ringkas' => $ringkas,
            'jabatan' => self::JABATAN,
        ]);
    }

    public function store(Request $request)
    {
        // Pastikan hanya ada satu akun Admin di database.
        $jumlahAdmin = DB::transaction(function () {
        $admin = User::where('role', 'admin')
            ->lockForUpdate()
            ->count();

        return $admin;
    });

    if ($jumlahAdmin >= 1) {
        return redirect()
            ->route('admin.dataadmin.index')
            ->with('galat', 'Akun Admin sudah terdaftar. Sistem hanya mengizinkan satu akun Admin.');
    }

    $data = $this->validasi($request);

    $user = new User();

    $user->forceFill([
        'name'      => $data['name'],
        'email'     => $data['email'],
        'no_hp'     => $data['no_hp'] ?? null,
        'jabatan'   => $data['jabatan'],
        'password'  => Hash::make($data['password']),
        'role'      => 'admin',
        'is_active' => true,
    ])->save();

    return redirect()
        ->route('admin.dataadmin.index')
        ->with('sukses', "Admin {$user->name} berhasil ditambahkan.");
    }

    public function update(Request $request, User $user)
    {
        abort_unless($user->role === 'admin', 404);

        $data = $this->validasi($request, $user);

        $isi = [
            'name'    => $data['name'],
            'email'   => $data['email'],
            'no_hp'   => $data['no_hp'] ?? null,
            'jabatan' => $data['jabatan'],
        ];

        if (filled($data['password'] ?? null)) {
            $isi['password'] = Hash::make($data['password']);
        }

        $user->forceFill($isi)->save();

        return redirect()
            ->route('admin.dataadmin.index', $request->only('q', 'status'))
            ->with('sukses', "Data admin {$user->name} berhasil diperbarui.");
    }

    public function status(Request $request, User $user)
    {
        abort_unless($user->role === 'admin', 404);

        if ($user->id === $request->user()->id) {
            return back()->with('galat', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $adminAktifLain = User::where('role', 'admin')
            ->where('is_active', true)
            ->where('id', '!=', $user->id)
            ->count();

        if ($user->is_active && $adminAktifLain === 0) {
            return back()->with('galat', 'Admin aktif terakhir tidak dapat dinonaktifkan.');
        }

        $aktifBaru = ! $user->is_active;
        $user->forceFill(['is_active' => $aktifBaru])->save();

        if (! $aktifBaru) {
            // Keluarkan admin ini dari semua sesi yang sedang aktif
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
            'jabatan'  => ['required', Rule::in(self::JABATAN)],
            'password' => $user
                ? ['nullable', 'string', 'min:8', 'confirmed']
                : ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required'      => 'Nama wajib diisi.',
            'name.max'           => 'Nama maksimal 150 karakter.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email sudah digunakan.',
            'no_hp.regex'        => 'Nomor HP tidak valid (6–20 karakter, hanya angka, +, - dan spasi).',
            'jabatan.required'   => 'Jabatan wajib dipilih.',
            'jabatan.in'         => 'Jabatan tidak dikenal.',
            'password.required'  => 'Kata sandi wajib diisi.',
            'password.min'       => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sama.',
        ]);
    }
}