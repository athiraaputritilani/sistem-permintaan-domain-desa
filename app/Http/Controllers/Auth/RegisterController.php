<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function show()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'            => ['required', 'string', 'max:150'],
            'email'           => ['required', 'email', 'max:150', 'unique:users,email'],
            'password'        => ['required', 'string', 'min:8', 'confirmed'],
            'kode_registrasi' => ['required', 'string'],
        ], [
            'name.required'            => 'Nama lengkap wajib diisi.',
            'email.required'           => 'Email wajib diisi.',
            'email.email'              => 'Format email tidak valid.',
            'email.unique'             => 'Email sudah terdaftar. Silakan masuk.',
            'password.required'        => 'Kata sandi wajib diisi.',
            'password.min'             => 'Kata sandi minimal 8 karakter.',
            'password.confirmed'       => 'Konfirmasi kata sandi tidak sama.',
            'kode_registrasi.required' => 'Kode registrasi admin wajib diisi.',
        ]);

        $kode = (string) config('sipdd.admin_registration_code');

        if ($kode === '' || ! hash_equals($kode, $data['kode_registrasi'])) {
            return back()
                ->withErrors(['kode_registrasi' => 'Kode registrasi admin tidak valid.'])
                ->onlyInput('name', 'email');
        }

        $user = new User();
        $user->forceFill([
            'name'      => $data['name'],
            'email'     => $data['email'],
            'password'  => Hash::make($data['password']),
            'role'      => 'admin',
            'is_active' => true,
        ])->save();

        // Tidak ada login otomatis. Tampilkan alert sukses di halaman daftar.
        return redirect()
            ->route('register')
            ->with('registered_email', $user->email);
    }
}