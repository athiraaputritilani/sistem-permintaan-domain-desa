<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Menampilkan halaman login SIPDD.
     */
    public function show()
    {
        return view('auth.login');
    }

    /**
     * Memproses login Admin dan Operator Desa.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $credentials = [
            'email' => $data['email'],
            'password' => $data['password'],
            'is_active' => true,
        ];

        // Memeriksa email, password, dan status akun.
        if (!Auth::attempt(
            $credentials,
            $request->boolean('remember')
        )) {
            return back()
                ->withErrors([
                    'email' => 'Email atau kata sandi salah, atau akun tidak aktif.',
                ])
                ->onlyInput('email');
        }

        // Memperbarui session setelah berhasil login.
        $request->session()->regenerate();

        $user = Auth::user();

        // Memastikan pengguna memiliki role yang diizinkan.
        if (!in_array($user->role, ['admin', 'operator'], true)) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->withErrors([
                    'email' => 'Akun tidak memiliki hak akses SIPDD.',
                ]);
        }

        // Mencatat waktu login terakhir.
        $user->forceFill([
            'last_login_at' => now(),
        ])->save();

        // Mengarahkan pengguna berdasarkan role.
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('operator.dashboard');
    }

    /**
     * Logout Admin maupun Operator Desa.
     */
    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
