<script>
    document.addEventListener('DOMContentLoaded', function () {
        @if (session('reset_password_value'))
            Swal.fire({
                icon: 'success',
                title: 'Kata Sandi Berhasil Direset',
                html: `
                    <p style="margin-bottom: 8px; font-size: 14px; color: #424752;">
                        Kata sandi baru telah berhasil digenerate dan dikirim ke email:
                    </p>
                    <p style="margin-bottom: 12px; font-size: 14px; font-weight: bold; color: #1e40af;">
                        {{ session('reset_user_email') }}
                    </p>
                    <div style="background-color: #fffbeb; border: 1px solid #fef3c7; border-left: 4px solid #f59e0b; border-radius: 6px; padding: 10px 12px; margin-bottom: 14px; text-align: left; font-size: 13px; color: #92400e; line-height: 1.4;">
                        <strong>Catatan:</strong> Jika email belum muncul di Kotak Masuk (Inbox), silakan periksa folder <strong>Spam</strong> atau <strong>Junk</strong>.
                    </div>
                    <p style="margin-bottom: 10px; font-size: 13px; color: #757684;">
                        Kata sandi baru untuk akun ini juga dapat disalin di bawah ini:
                    </p>
                    <div style="background: #f0f3ff; border: 1px dashed #1e40af; border-radius: 8px; padding: 12px; font-family: monospace; font-size: 16px; font-weight: bold; color: #1e40af; user-select: all; text-align: center;">
                        {{ session('reset_password_value') }}
                    </div>
                `,
                confirmButtonText: 'Oke',
                confirmButtonColor: '#1e40af'
            });
        @elseif (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: @json(session('success')),
                timer: 3000,
                showConfirmButton: false
            });
        @endif

        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Terjadi Kesalahan',
                text: @json(session('error')),
                confirmButtonColor: '#ba1a1a',
                confirmButtonText: 'Tutup'
            });
        @endif

        @if ($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Gagal Menyimpan Data',
                html: `
                    <ul style="text-align: left; margin: 0; padding-left: 20px; font-size: 14px; color: #ba1a1a;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                `,
                confirmButtonColor: '#ba1a1a',
                confirmButtonText: 'Periksa Kembali'
            });
        @endif
    });
</script>

