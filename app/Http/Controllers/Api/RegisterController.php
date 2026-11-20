<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class RegisterController extends Controller
{
    private function store() { return Cache::store('file'); }

    private function kirimOtp(string $email, array $data)
    {
        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $this->store()->put('reg:' . strtolower($email), [
            'data'  => $data,
            'otp'   => Hash::make($otp),
            'tries' => 0,
        ], now()->addMinutes(10));

        $html = '<div style="font-family:Arial,sans-serif;max-width:420px;margin:auto;padding:24px;border:1px solid #e5e7eb;border-radius:12px">'
              . '<h2 style="color:#0b4f9c;margin:0 0 12px">INVENTA</h2>'
              . '<p>Halo! Gunakan kode berikut untuk menyelesaikan pendaftaran akunmu:</p>'
              . '<p style="font-size:32px;font-weight:bold;letter-spacing:8px;margin:16px 0">' . $otp . '</p>'
              . '<p style="color:#6b7280;font-size:13px">Kode berlaku 10 menit. Jangan bagikan kode ini ke siapa pun. Abaikan email ini jika kamu tidak merasa mendaftar.</p>'
              . '</div>';
        Mail::html($html, fn ($m) => $m->to($email)->subject('Kode OTP INVENTA'));
    }

    public function getProdi()
    {
        $prodi = DB::table('prodi')
            ->where('status', true)
            ->orderBy('nama', 'asc')
            ->select('id', 'nama')
            ->get();

        return response()->json([
            'status' => true,
            'data'   => $prodi,
        ]);
    }

    public function register(Request $request)
    {
        $d = $request->validate([
            'nama'     => 'required|string|max:255',
            'nim'      => 'required|string|max:30|unique:pengguna,nim',
            'email'    => ['required','email','max:255','regex:/^[^@\s]+@mhs\.polines\.ac\.id$/i','unique:pengguna,email'],
            'no_hp'    => 'nullable|string|max:20',
            'password' => 'required|string|min:8',
            'prodi_id' => 'required|integer|exists:prodi,id',
            'foto_ktm' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        $targetDir = public_path('images/foto_ktm');
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        // Hapus file temp lama jika ada pendaftaran sebelumnya dengan email sama yang belum diverifikasi
        $prev = $this->store()->get('reg:' . strtolower($d['email']));
        if ($prev && !empty($prev['data']['temp_ktm'])) {
            $oldTemp = $targetDir . '/' . $prev['data']['temp_ktm'];
            if (file_exists($oldTemp)) {
                @unlink($oldTemp);
            }
        }

        if ($request->hasFile('foto_ktm')) {
            $file = $request->file('foto_ktm');
            $ext = $file->getClientOriginalExtension() ?: 'jpg';
            $tempName = 'temp_' . uniqid() . '_' . time() . '.' . $ext;
            $file->move($targetDir, $tempName);
            $d['temp_ktm'] = $tempName;
            $d['ktm_ext']  = $ext;
        }
        unset($d['foto_ktm']);

        try {
            $this->kirimOtp($d['email'], $d);
        } catch (\Throwable $e) {
            report($e);
            return response()->json(['message' => 'Gagal mengirim email OTP'], 500);
        }

        return response()->json(['message' => 'OTP dikirim ke email', 'email' => $d['email']]);
    }

    public function resend(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $row = $this->store()->get('reg:' . strtolower($request->email));
        if (!$row) {
            return response()->json(['message' => 'Sesi pendaftaran habis, daftar ulang'], 410);
        }
        try {
            $this->kirimOtp($request->email, $row['data']);
        } catch (\Throwable $e) {
            report($e);
            return response()->json(['message' => 'Gagal mengirim email OTP'], 500);
        }
        return response()->json(['message' => 'OTP dikirim ulang']);
    }

    public function verify(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp'   => 'required|digits:6',
        ]);

        $key = 'reg:' . strtolower($request->email);
        $row = $this->store()->get($key);
        if (!$row) {
            return response()->json(['message' => 'Kode kedaluwarsa, daftar ulang'], 410);
        }
        if ($row['tries'] >= 5) {
            $this->store()->forget($key);
            return response()->json(['message' => 'Terlalu banyak percobaan, daftar ulang'], 429);
        }
        if (!Hash::check($request->otp, $row['otp'])) {
            $row['tries']++;
            $this->store()->put($key, $row, now()->addMinutes(10));
            return response()->json(['message' => 'Kode OTP salah'], 422);
        }

        $d = $row['data'];
        $id = DB::table('pengguna')->insertGetId([
            'nama'          => $d['nama'],
            'nim'           => $d['nim'],
            'email'         => $d['email'],
            'no_hp'         => $d['no_hp'] ?? null,
            'password_hash' => Hash::make($d['password']),
            'prodi_id'      => $d['prodi_id'] ?? null,
            'role_id'       => 3,
            'aktif'         => true,
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        $fotoKtmNama = null;
        if (!empty($d['temp_ktm'])) {
            $targetDir = public_path('images/foto_ktm');
            $ext = $d['ktm_ext'] ?? 'jpg';
            $finalName = "{$id}_" . time() . ".{$ext}";
            $tempPath = $targetDir . '/' . $d['temp_ktm'];
            $finalPath = $targetDir . '/' . $finalName;

            if (file_exists($tempPath)) {
                if (rename($tempPath, $finalPath)) {
                    $fotoKtmNama = $finalName;
                    DB::table('pengguna')->where('id', $id)->update([
                        'foto_ktm' => $finalName,
                    ]);
                }
            }
        }

        $this->store()->forget($key);

        return response()->json([
            'message'  => 'Pendaftaran berhasil',
            'id'       => $id,
            'foto_ktm' => $fotoKtmNama,
        ], 201);
    }
}