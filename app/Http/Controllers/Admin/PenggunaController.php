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
    /**
     * Menampilkan daftar akun Operator Desa yang aktif.
     */
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $daftar = User::with('desa.kecamatan')
            ->where('role', 'operator')
            ->where('is_active', true)
            ->when($q !== '', function ($qr) use ($q) {
                $qr->where(function ($w) use ($q) {
                    $w->where('name', 'like', "%{$q}%")
                      ->orWhere('email', 'like', "%{$q}%")
                      ->orWhereHas('desa', function ($desa) use ($q) {
                          $desa->where('nama_desa', 'like', "%{$q}%");
                      });
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pengguna.index', [
            'daftar' => $daftar,
            'q'      => $q,
            'peran'  => [
                'operator' => 'Operator Desa',
            ],
            'desas'  => Desa::with('kecamatan')
                ->orderBy('nama_desa')
                ->get(),
        ]);
    }

    /**
     * Membuat akun Operator Desa.
     * Setiap desa hanya boleh memiliki satu Operator aktif.
     */
    public function store(Request $request)
    {
        $data = $this->validasi($request);

        $user = DB::transaction(function () use ($data) {
            Desa::whereKey($data['desa_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $sudahAda = User::where('role', 'operator')
                ->where('desa_id', $data['desa_id'])
                ->where('is_active', true)
                ->exists();

            if ($sudahAda) {
                return null;
            }

            $user = new User();

            $user->forceFill([
                'name'      => $data['name'],
                'email'     => $data['email'],
                'no_hp'     => $data['no_hp'] ?? null,
                'role'      => 'operator',
                'desa_id'   => $data['desa_id'],
                'password'  => Hash::make($data['password']),
                'is_active' => true,
            ])->save();

            return $user;
        });

        if (! $user) {
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->with('galat', 'Desa tersebut sudah memiliki Operator aktif.');
        }

        return redirect()
            ->route('admin.pengguna.index')
            ->with('sukses', "Akun Operator Desa {$user->name} berhasil ditambahkan.");
    }

    /**
     * Memperbarui data Operator Desa.
     */
    public function update(Request $request, User $user)
    {
        abort_unless($user->role === 'operator', 404);

        $data = $this->validasi($request, $user);

        $berhasil = DB::transaction(function () use ($data, $user) {
            Desa::whereKey($data['desa_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($user->is_active) {
                $sudahAda = User::where('role', 'operator')
                    ->where('desa_id', $data['desa_id'])
                    ->where('is_active', true)
                    ->where('id', '!=', $user->id)
                    ->exists();

                if ($sudahAda) {
                    return false;
                }
            }

            $isi = [
                'name'    => $data['name'],
                'email'   => $data['email'],
                'no_hp'   => $data['no_hp'] ?? null,
                'desa_id' => $data['desa_id'],
            ];

            if (filled($data['password'] ?? null)) {
                $isi['password'] = Hash::make($data['password']);
            }

            $user->forceFill($isi)->save();

            return true;
        });

        if (! $berhasil) {
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->with('galat', 'Desa tujuan sudah memiliki Operator aktif.');
        }

        return redirect()
            ->route('admin.pengguna.index', $request->only('q', 'page'))
            ->with('sukses', "Data Operator Desa {$user->name} berhasil diperbarui.");
    }

    /**
     * Mengaktifkan atau menonaktifkan akun Operator Desa.
     */
    public function status(Request $request, User $user)
    {
        abort_unless($user->role === 'operator', 404);

        $aktifBaru = ! $user->is_active;

        $berhasil = DB::transaction(function () use ($user, $aktifBaru) {
            Desa::whereKey($user->desa_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($aktifBaru) {
                $sudahAda = User::where('role', 'operator')
                    ->where('desa_id', $user->desa_id)
                    ->where('is_active', true)
                    ->where('id', '!=', $user->id)
                    ->exists();

                if ($sudahAda) {
                    return false;
                }
            }

            $user->forceFill([
                'is_active' => $aktifBaru,
            ])->save();

            return true;
        });

        if (! $berhasil) {
            return back()->with(
                'galat',
                'Operator lain di desa tersebut masih aktif. Nonaktifkan akun tersebut terlebih dahulu.'
            );
        }

        if (! $aktifBaru) {
            DB::table('sessions')
                ->where('user_id', $user->id)
                ->delete();
        }

        return back()->with(
            'sukses',
            'Akun '.$user->name.' berhasil '.(
                $aktifBaru ? 'diaktifkan.' : 'dinonaktifkan.'
            )
        );
    }

    /**
     * Validasi data Operator Desa.
     */
    private function validasi(Request $request, ?User $user = null): array
    {
        return $request->validate([
            'name' => [
                'required',
                'string',
                'max:150',
            ],

            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('users', 'email')->ignore($user?->id),
            ],

            'no_hp' => [
                'nullable',
                'string',
                'max:20',
                'regex:/^[0-9+\-\s]{6,20}$/',
            ],

            'desa_id' => [
                'required',
                'integer',
                'exists:desas,id',
            ],

            'password' => $user
                ? ['nullable', 'string', 'min:8', 'confirmed']
                : ['required', 'string', 'min:8', 'confirmed'],

        ], [
            'name.required' => 'Nama Operator wajib diisi.',
            'name.max' => 'Nama maksimal 150 karakter.',

            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan pengguna lain.',

            'no_hp.regex' => 'Nomor HP tidak valid.',

            'desa_id.required' => 'Desa wajib dipilih.',
            'desa_id.exists' => 'Data desa tidak ditemukan.',

            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sama.',
        ]);
    }
}