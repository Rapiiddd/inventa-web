<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemberitahuan Pergantian Admin UKM</title>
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
                            <h2 style="font-size: 18px; color: #0f172a; margin-top: 0; margin-bottom: 16px;">Halo, {{ $oldAdmin->nama }}!</h2>
                            <p style="font-size: 14px; line-height: 1.6; color: #475569; margin-bottom: 20px;">
                                Kami menginformasikan bahwa peran Anda sebagai Admin UKM untuk <strong>{{ $ukm->nama_ukm }}</strong> telah <strong>diganti</strong> oleh Administrator pada <strong>{{ now()->translatedFormat('d F Y, H:i') }} WIB</strong>.
                            </p>

                            <div style="background-color: #f8fafc; border: 1px solid #cbd5e1; border-left: 4px solid #0b4f9c; border-radius: 6px; padding: 14px 16px; margin-bottom: 20px; font-size: 14px; color: #334155; line-height: 1.6;">
                                @if($newAdmin)
                                    <strong>Admin UKM Baru:</strong> {{ $newAdmin->nama }}<br>
                                    <strong>Email Admin UKM Baru:</strong> {{ $newAdmin->email }}
                                @else
                                    <strong>Status Admin UKM:</strong> Belum ada Admin UKM baru yang ditugaskan.
                                @endif
                            </div>

                            <p style="font-size: 13px; line-height: 1.6; color: #64748b; margin-bottom: 0;">
                                Jika Anda memerlukan informasi lebih lanjut atau merasa ini adalah kekeliruan, silakan hubungi Administrator sistem.
                            </p>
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
