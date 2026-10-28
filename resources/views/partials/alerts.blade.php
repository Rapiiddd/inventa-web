<script>
    document.addEventListener('DOMContentLoaded', function () {
        @if (session('reset_password_value'))
            Swal.fire({
                icon: 'success',
                title: 'Kata Sandi Berhasil Direset',
                html: `
                    <p style="margin-bottom: 12px; font-size: 14px; color: #424752;">
                        Kata sandi baru untuk akun ini hanya ditampilkan <strong>satu kali</strong>. Segera catat atau simpan dengan aman:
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
                text: "{{ session('success') }}",
                timer: 3000,
                showConfirmButton: false
            });
        @endif

        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Terjadi Kesalahan',
                text: "{{ session('error') }}",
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

