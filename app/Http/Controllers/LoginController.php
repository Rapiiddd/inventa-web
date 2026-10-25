<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function authenticate(Request $request)
    {   /*
        // 1. Validasi Format Email harus @mhs.polines.ac.id
        $request->validate([
            'email' => [
                'required',
                'email',
                'regex:/^[a-zA-Z0-9._%+-]+@mhs\.polines\.ac\.id$/'
            ],
            'password' => 'required',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.regex' => 'Email harus menggunakan domain resmi @mhs.polines.ac.id',
            'password.required' => 'Password wajib diisi.'
        ]);
        */

        // 2. Cek keberadaan Email di Database
        $user = Pengguna::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'Email tidak terdaftar dalam sistem.',
            ])->onlyInput('email');
        }

        // Cek Akun Aktif
        if (!$user->aktif) {
            return back()->withErrors([
                'email' => 'Akun Anda tidak aktif. Silakan hubungi admin.',
            ])->onlyInput('email');
        }

        // 3. Cek Password
        if (!Hash::check($request->password, $user->password_hash)) {
            return back()->withErrors([
                'password' => 'Password yang Anda masukkan salah.',
            ])->onlyInput('email');
        }

        // 4. Cek Role — hanya role 1 dan 2 yang diizinkan
        if (!in_array($user->role_id, [1, 2])) {
            return back()->withErrors([
                'email' => 'Akses ditolak. Halaman ini hanya untuk admin.',
            ])->onlyInput('email');
        }

        // Login Pengguna
        Auth::login($user, $request->has('remember'));
        $request->session()->regenerate();

        // 4. Redirect Berdasarkan Role ID
        if ($user->role_id === 1) {
            return redirect()->intended('/manajemen_admin');
        } elseif ($user->role_id === 2) {
            return redirect()->intended('/dashboard_admin_ukm');
        }

        return redirect('/');
    }
}