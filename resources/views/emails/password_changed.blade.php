<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemberitahuan Perubahan Kata Sandi</title>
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
                            <h2 style="font-size: 18px; color: #0f172a; margin-top: 0; margin-bottom: 16px;">Halo, {{ $user->nama }}!</h2>
                            <p style="font-size: 14px; line-height: 1.6; color: #475569; margin-bottom: 20px;">
                                Pemberitahuan keamanan: Kata sandi untuk akun INVENTA Anda baru saja berhasil diperbarui pada <strong>{{ now()->translatedFormat('d F Y, H:i') }} WIB</strong>.
                            </p>

                            <div style="background-color: #f0fdf4; border: 1px solid #bbf7d0; border-left: 4px solid #16a34a; border-radius: 6px; padding: 14px 16px; margin-bottom: 20px; font-size: 14px; color: #166534; line-height: 1.5;">
                                <strong>Status:</strong> Kata sandi akun Anda telah berhasil diperbarui dan aktif.
                            </div>

                            <p style="font-size: 13px; line-height: 1.6; color: #64748b; margin-bottom: 24px;">
                                Jika Anda yang melakukan perubahan ini, Anda dapat mengabaikan email ini. Namun jika Anda merasa tidak pernah mengubah kata sandi, segera hubungi Administrator sistem atau lakukan pemulihan akun.
                            </p>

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
