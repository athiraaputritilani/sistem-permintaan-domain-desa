<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Desa;
use App\Models\Kecamatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Rule;

class OperatorAuthController extends Controller
{
    // Menampilkan halaman login Operator Desa
    public function showLogin()
    {
        return view('auth.operator-login');
    }

    // Memproses login Operator Desa
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $credentials['role'] = 'operator';
        $credentials['is_active'] = true;

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->route('operator.dashboard');
        }

        return back()
            ->withErrors([
                'email' => 'Email atau password salah, atau akun tidak aktif.',
            ])
            ->onlyInput('email');
    }

    // Menampilkan halaman registrasi
    public function showRegister()
    {
        $kecamatans = Kecamatan::with('desas')
            ->orderBy('nama_kecamatan')
            ->get();

        return view('auth.operator-register', compact('kecamatans'));
    }

    // Memproses registrasi Operator Desa
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],

            'kecamatan_id' => [
                'required',
                'exists:kecamatans,id',
            ],

            'desa_id' => [
                'required',
                Rule::exists('desas', 'id')
                    ->where('kecamatan_id', $request->kecamatan_id),
            ],

            'email' => [
                'required',
                'email',
                'max:150',
                'unique:users,email',
            ],

            'no_hp' => [
                'required',
                'string',
                'max:20',
            ],

            'password' => [
                'required',
                'confirmed',
                Password::min(8),
            ],
        ], [
            'kecamatan_id.required' => 'Silakan pilih kecamatan.',
            'desa_id.required' => 'Silakan pilih desa.',
            'desa_id.exists' => 'Desa tidak sesuai dengan kecamatan yang dipilih.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sesuai.',
        ]);

        // Memastikan desa yang dipilih tersedia
        $desa = Desa::findOrFail($validated['desa_id']);

        // Menyimpan akun Operator Desa
        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'no_hp' => $validated['no_hp'],
            'desa_id' => $desa->id,
            'role' => 'operator',
            'is_active' => true,
        ]);

        // Mengarahkan pengguna ke halaman login
        return redirect()
            ->route('operator.login')
            ->with('success', 'Akun berhasil dibuat. Silakan login menggunakan email dan kata sandi Anda.');
    }

    // Logout Operator Desa
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
