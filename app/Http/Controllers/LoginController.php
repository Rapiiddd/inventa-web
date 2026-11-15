<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function authenticate(Request $request)
    {
        // 1. Cek keberadaan Email di Database (hanya akun yang tampil = true)
        $user = Pengguna::where('email', $request->email)
            ->where('tampil', true)
            ->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'Email tidak terdaftar dalam sistem.',
            ])->onlyInput('email');
        }

        // Cek Akun Aktif
        if (!$user->aktif) {
            return back()->withErrors([
                'email' => 'Akun Anda dinonaktifkan.',
            ])->onlyInput('email');
        }

        // 2. Cek Password
        if (!Hash::check($request->password, $user->password_hash)) {
            return back()->withErrors([
                'password' => 'Password yang Anda masukkan salah.',
            ])->onlyInput('email');
        }

        // 3. Cek Role — hanya role 1 dan 2 yang diizinkan
        if (!in_array($user->role_id, [1, 2])) {
            return back()->withErrors([
                'email' => 'Akses ditolak. Halaman ini hanya untuk admin.',
            ])->onlyInput('email');
        }

        // Cek Admin UKM (role_id = 2) harus memiliki UKM terdaftar
        if ($user->role_id === 2 && !$user->ukm()->exists()) {
            return back()->withErrors([
                'email' => 'akun anda belum punya ukm silahkan hubungi admin aplikasi',
            ])->onlyInput('email');
        }

        // Update last_login_at
        $user->last_login_at = now();
        $user->save();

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
