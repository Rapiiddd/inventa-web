<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemberitahuan Keamanan Akun</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f6f9; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #1e293b;">
    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f4f6f9; padding: 30px 15px;">
        <tr>
            <td align="center">
                <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 520px; background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); border: 1px solid #e2e8f0;">
                    <!-- Header -->
                    <tr>
                        <td style="background-color: #0b4f9c; padding: 24px; text-align: center;">
                            <h1 style="color: #ffffff; margin: 0; font-size: 22px; font-weight: 700; letter-spacing: 1px;">INVENTA</h1>
                            <p style="color: #bfdbfe; margin: 4px 0 0 0; font-size: 13px;">Sistem Inventaris Kampus</p>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td style="padding: 32px 28px;">
                            <h2 style="font-size: 18px; color: #0f172a; margin-top: 0; margin-bottom: 12px;">Halo, {{ $user->nama }}</h2>
                            <p style="font-size: 14px; line-height: 1.6; color: #475569; margin-bottom: 20px;">
                                @if(!empty($byAdmin))
                                    Kami menginformasikan bahwa <strong>Kata Sandi</strong> akun INVENTA Anda telah diubah oleh <strong>Admin Aplikasi</strong>.
                                @else
                                    Kami menginformasikan bahwa data akun INVENTA Anda pada bagian <strong>{{ $changeType === 'email' ? 'Alamat Email' : 'Kata Sandi' }}</strong> telah berhasil diperbarui.
                                @endif
                            </p>

                            <!-- Detail Rincian Aktivitas -->
                            <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px 20px; margin-bottom: 24px;">
                                <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="font-size: 13px; line-height: 1.8; color: #334155;">
                                    <tr>
                                        <td style="width: 120px; color: #64748b;">Aktivitas:</td>
                                        <td style="font-weight: 600; color: #0f172a;">{{ $changeType === 'email' ? 'Pembaruan Alamat Email' : 'Pembaruan Kata Sandi' }}</td>
                                    </tr>
                                    <tr>
                                        <td style="color: #64748b;">Waktu:</td>
                                        <td style="font-weight: 600; color: #0f172a;">{{ $time }}</td>
                                    </tr>
                                    @if($location)
                                    <tr>
                                        <td style="color: #64748b;">Perkiraan Lokasi:</td>
                                        <td style="font-weight: 600; color: #0f172a;">{{ $location }}</td>
                                    </tr>
                                    @endif
                                    @if($ipAddress)
                                    <tr>
                                        <td style="color: #64748b;">Alamat IP:</td>
                                        <td style="font-family: monospace; font-size: 12px; color: #0f172a;">{{ $ipAddress }}</td>
                                    </tr>
                                    @endif
                                    @if($device)
                                    <tr>
                                        <td style="color: #64748b;">Perangkat:</td>
                                        <td style="font-size: 12px; color: #475569;">{{ $device }}</td>
                                    </tr>
                                    @endif
                                </table>
                            </div>

                            @if($changeType === 'email')
                            <div style="background-color: #f1f5f9; border: 1px solid #cbd5e1; border-radius: 6px; padding: 12px 14px; margin-bottom: 20px; font-size: 13px; color: #334155; line-height: 1.5;">
                                <strong>Pemberitahuan:</strong> Email ini dikirimkan ke alamat email lama Anda sebagai langkah verifikasi bahwa alamat email akun Anda telah diperbarui. Demi melindungi privasi dan keamanan akun, alamat email baru tidak dicantumkan pada pesan ini.
                            </div>
                            @endif

                            <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 12px 14px; margin-bottom: 24px; font-size: 13px; color: #475569; line-height: 1.5;">
                                @if(!empty($byAdmin))
                                    Jika Anda memiliki pertanyaan atau merasa tidak meminta perubahan ini, silahkan hubungi admin aplikasi.
                                @else
                                    Jika Anda yang melakukan pembaruan ini, tidak ada tindakan lebih lanjut yang diperlukan. Namun jika Anda merasa tidak melakukannya, silakan segera hubungi pihak Administrator INVENTA.
                                @endif
                            </div>

                            <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td align="center">
                                        <a href="{{ url('/login') }}" target="_blank" style="display: inline-block; background-color: #0b4f9c; color: #ffffff; text-decoration: none; font-size: 14px; font-weight: 600; padding: 12px 28px; border-radius: 6px;">Ke Halaman Login</a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f8fafc; border-top: 1px solid #e2e8f0; padding: 20px; text-align: center;">
                            <p style="font-size: 12px; color: #94a3b8; margin: 0;">
                                Email ini dikirim secara otomatis oleh sistem INVENTA.<br>
                                Harap tidak membalas email ini.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
