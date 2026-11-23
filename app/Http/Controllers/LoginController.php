<?php

namespace App\Http\Controllers;

use App\Mail\ResetPasswordMail;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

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

    /**
     * Fitur lupa kata sandi: cek email di database dan kirim password baru via email.
     */
    public function forgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email'    => 'Format alamat email tidak valid.',
        ]);

        $email = trim(strtolower($request->email));

        $user = Pengguna::whereRaw('LOWER(email) = ?', [$email])
            ->where('tampil', true)
            ->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Alamat email tidak terdaftar dalam sistem.',
            ], 404);
        }

        // Hanya izinkan akun dengan role_id 1 (Admin Aplikasi) atau 2 (Admin UKM)
        if (!in_array($user->role_id, [1, 2])) {
            return response()->json([
                'success' => false,
                'message' => 'Fitur ini hanya dapat digunakan oleh akun Admin Aplikasi atau Admin UKM.',
            ], 403);
        }

        if (!$user->aktif) {
            return response()->json([
                'success' => false,
                'message' => 'Akun dengan email ini sedang dinonaktifkan. Silakan hubungi Administrator.',
            ], 403);
        }

        // Generate password baru acak
        $newPassword = Str::password(12, true, true, false, false);
        $user->password_hash = Hash::make($newPassword);
        $user->save();

        // Kirim email kata sandi baru
        try {
            Mail::to($user->email)->send(new ResetPasswordMail($user, $newPassword));
        } catch (\Throwable $e) {
            Log::error("Gagal mengirim email reset password ke {$user->email}: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengirim email kata sandi. Pastikan koneksi atau coba lagi nanti.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Kata sandi baru berhasil dibuat dan telah dikirim ke email ' . $user->email . '.',
        ]);
    }
}
