<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Kata Sandi</title>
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
                                Kata sandi untuk akun INVENTA Anda telah berhasil dibuat ulang. Berikut adalah kata sandi sementara yang dapat Anda gunakan:
                            </p>

                            <!-- Password Box -->
                            <div style="background-color: #eff6ff; border: 1px dashed #3b82f6; border-radius: 8px; padding: 16px; text-align: center; margin-bottom: 24px;">
                                <span style="display: block; font-size: 12px; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 6px;">Kata Sandi Baru</span>
                                <div style="font-family: 'JetBrains Mono', Courier, monospace; font-size: 22px; font-weight: bold; color: #1d4ed8; letter-spacing: 2px; user-select: all;">
                                    {{ $newPassword }}
                                </div>
                            </div>

                            <p style="font-size: 13px; line-height: 1.6; color: #64748b; margin-bottom: 24px;">
                                <strong>Penting:</strong> Demi keamanan akun Anda, silakan segera login dan ubah kata sandi ini melalui menu profil atau pengaturan akun.
                            </p>

                            <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td align="center">
                                        <a href="{{ url('/login') }}" target="_blank" style="display: inline-block; background-color: #0b4f9c; color: #ffffff; text-decoration: none; font-size: 14px; font-weight: 600; padding: 12px 28px; border-radius: 6px;">Login Sekarang</a>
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
                                Harap tidak membalas email ini. Jika Anda tidak mengenali aktivitas ini, hubungi Administrator.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
