<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>INVENTA - Campus Asset & Logistics Portal</title>
    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    @vite(['resources/js/app.js'])
</head>
<body>
  <header class="header">
    <div class="header-container">
      <div class="brand">
        <div class="brand-icon">
          <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M2.5 16.6667C2.04167 16.6667 1.64931 16.5035 1.32292 16.1771C0.996528 15.8507 0.833333 15.4583 0.833333 15V5.60417C0.583333 5.45139 0.381944 5.25347 0.229167 5.01042C0.0763889 4.76736 0 4.48611 0 4.16667V1.66667C0 1.20833 0.163194 0.815972 0.489583 0.489583C0.815972 0.163194 1.20833 0 1.66667 0H15C15.4583 0 15.8507 0.163194 16.1771 0.489583C16.5035 0.815972 16.6667 1.20833 16.6667 1.66667V4.16667C16.6667 4.48611 16.5903 4.76736 16.4375 5.01042C16.2847 5.25347 16.0833 5.45139 15.8333 5.60417V15C15.8333 15.4583 15.6701 15.8507 15.3438 16.1771C15.0174 16.5035 14.625 16.6667 14.1667 16.6667H2.5ZM2.5 5.83333V15H14.1667V5.83333H2.5ZM1.66667 4.16667H15V1.66667H1.66667V4.16667ZM5.83333 10H10.8333V8.33333H5.83333V10Z" fill="white"/>
          </svg>
        </div>
        <div class="brand-text">
          <div class="brand-title-row">
            <span class="brand-title">INVENTA</span>
         <!--   <span class="brand-badge">CAMPUS</span> -->
          </div>
         <!-- <span class="brand-subtitle">Asset Custody & Dispatch</span> -->
        </div>
      </div>
    </div>
  </header>

  <main class="main">
    <div class="login-card">
      <div class="login-header">
        <div class="logo-icon">
          <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M3 20C2.45 20 1.97917 19.8042 1.5875 19.4125C1.19583 19.0208 1 18.55 1 18V6.725C0.7 6.54167 0.458333 6.30417 0.275 6.0125C0.0916667 5.72083 0 5.38333 0 5V2C0 1.45 0.195833 0.979167 0.5875 0.5875C0.979167 0.195833 1.45 0 2 0H18C18.55 0 19.0208 0.195833 19.4125 0.5875C19.8042 0.979167 20 1.45 20 2V5C20 5.38333 19.9083 5.72083 19.725 6.0125C19.5417 6.30417 19.3 6.54167 19 6.725V18C19 18.55 18.8042 19.0208 18.4125 19.4125C18.0208 19.8042 17.55 20 17 20H3ZM3 7V18H17V7H3ZM2 5H18V2H2V5ZM7 12H13V10H7V12Z" fill="white"/>
          </svg>
        </div>
        <h1 class="login-title">INVENTA</h1>
        <p class="login-subtitle">Campus Asset & Logistics Portal</p>
      </div>

      <form class="login-form" action="{{ route('login.post') }}" method="POST">
        @csrf

        @if ($errors->any())
            <div style="color: #d9534f; background-color: #f2dede; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 13px;">
            {{ $errors->first() }}
            </div>
        @endif

        <div class="field-group">
            <label class="field-label" for="email">Email</label>
            <div class="input-wrapper">
            <span class="input-icon">
                <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M1.66667 16.6667C1.20833 16.6667 0.815972 16.5035 0.489583 16.1771C0.163194 15.8507 0 15.4583 0 15V5.83333C0 5.375 0.163194 4.98264 0.489583 4.65625C0.815972 4.32986 1.20833 4.16667 1.66667 4.16667H5.83333V1.66667C5.83333 1.20833 5.99653 0.815972 6.32292 0.489583C6.64931 0.163194 7.04167 0 7.5 0H9.16667C9.625 0 10.0174 0.163194 10.3438 0.489583C10.6701 0.815972 10.8333 1.20833 10.8333 1.66667V4.16667H15C15.4583 4.16667 15.8507 4.32986 16.1771 4.65625C16.5035 4.98264 16.6667 5.375 16.6667 5.83333V15C16.6667 15.4583 16.5035 15.8507 16.1771 16.1771C15.8507 16.5035 15.4583 16.6667 15 16.6667H1.66667ZM1.66667 15H15V5.83333H10.8333C10.8333 6.29167 10.6701 6.68403 10.3438 7.01042C10.0174 7.33681 9.625 7.5 9.16667 7.5H7.5C7.04167 7.5 6.64931 7.33681 6.32292 7.01042C5.99653 6.68403 5.83333 6.29167 5.83333 5.83333H1.66667V15ZM3.33333 13.3333H8.33333V12.9583C8.33333 12.7222 8.26736 12.5035 8.13542 12.3021C8.00347 12.1007 7.81944 11.9444 7.58333 11.8333C7.30556 11.7083 7.02431 11.6146 6.73958 11.5521C6.45486 11.4896 6.15278 11.4583 5.83333 11.4583C5.51389 11.4583 5.21181 11.4896 4.92708 11.5521C4.64236 11.6146 4.36111 11.7083 4.08333 11.8333C3.84722 11.9444 3.66319 12.1007 3.53125 12.3021C3.39931 12.5035 3.33333 12.7222 3.33333 12.9583V13.3333ZM10 12.0833H13.3333V10.8333H10V12.0833ZM5.83333 10.8333C6.18056 10.8333 6.47569 10.7118 6.71875 10.4688C6.96181 10.2257 7.08333 9.93056 7.08333 9.58333C7.08333 9.23611 6.96181 8.94097 6.71875 8.69792C6.47569 8.45486 6.18056 8.33333 5.83333 8.33333C5.48611 8.33333 5.19097 8.45486 4.94792 8.69792C4.70486 8.94097 4.58333 9.23611 4.58333 9.58333C4.58333 9.93056 4.70486 10.2257 4.94792 10.4688C5.19097 10.7118 5.48611 10.8333 5.83333 10.8333ZM10 9.58333H13.3333V8.33333H10V9.58333ZM7.5 5.83333H9.16667V1.66667H7.5V5.83333Z" fill="#444653"/>
                </svg>
            </span>
            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="admin@gmail.com" autocomplete="email" required>
            </div>
        </div>

        <div class="field-group">
            <div class="field-label-row">
            <label class="field-label" for="password">Kata Sandi</label>
            <a href="javascript:void(0)" class="forgot-link" id="btn-forgot-password">Lupa Kata Sandi?</a>
            </div>
            <div class="input-wrapper">
            <span class="input-icon">
                <svg width="20" height="10" viewBox="0 0 20 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M5 6.66667C4.54167 6.66667 4.14931 6.50347 3.82292 6.17708C3.49653 5.85069 3.33333 5.45833 3.33333 5C3.33333 4.54167 3.49653 4.14931 3.82292 3.82292C4.14931 3.49653 4.54167 3.33333 5 3.33333C5.45833 3.33333 5.85069 3.49653 6.17708 3.82292C6.50347 4.14931 6.66667 4.54167 6.66667 5C6.66667 5.45833 6.50347 5.85069 6.17708 6.17708C5.85069 6.50347 5.45833 6.66667 5 6.66667ZM5 10C3.61111 10 2.43056 9.51389 1.45833 8.54167C0.486111 7.56944 0 6.38889 0 5C0 3.61111 0.486111 2.43056 1.45833 1.45833C2.43056 0.486111 3.61111 0 5 0C5.93056 0 6.77431 0.229167 7.53125 0.6875C8.28819 1.14583 8.88889 1.75 9.33333 2.5H16.6667L19.1667 5L15.4167 8.75L13.75 7.5L12.0833 8.75L10.3125 7.5H9.33333C8.88889 8.25 8.28819 8.85417 7.53125 9.3125C6.77431 9.77083 5.93056 10 5 10ZM5 8.33333C5.77778 8.33333 6.46181 8.09722 7.05208 7.625C7.64236 7.15278 8.03472 6.55556 8.22917 5.83333H10.8333L12.0417 6.6875L13.75 5.41667L15.2292 6.5625L16.7917 5L15.9583 4.16667H8.22917C8.03472 3.44444 7.64236 2.84722 7.05208 2.375C6.46181 1.90278 5.77778 1.66667 5 1.66667C4.08333 1.66667 3.29861 1.99306 2.64583 2.64583C1.99306 3.29861 1.66667 4.08333 1.66667 5C1.66667 5.91667 1.99306 6.70139 2.64583 7.35417C3.29861 8.00694 4.08333 8.33333 5 8.33333Z" fill="#444653"/>
                </svg>
            </span>
            <input type="password" id="password" name="password" placeholder="••••••••••••" required>
            <button type="button" class="toggle-password" aria-label="Toggle password visibility">
                <svg width="19" height="13" viewBox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M9.16667 10C10.2083 10 11.0938 9.63542 11.8229 8.90625C12.5521 8.17708 12.9167 7.29167 12.9167 6.25C12.9167 5.20833 12.5521 4.32292 11.8229 3.59375C11.0938 2.86458 10.2083 2.5 9.16667 2.5C8.125 2.5 7.23958 2.86458 6.51042 3.59375C5.78125 4.32292 5.41667 5.20833 5.41667 6.25C5.41667 7.29167 5.78125 8.17708 6.51042 8.90625C7.23958 9.63542 8.125 10 9.16667 10ZM9.16667 8.5C8.54167 8.5 8.01042 8.28125 7.57292 7.84375C7.13542 7.40625 6.91667 6.875 6.91667 6.25C6.91667 5.625 7.13542 5.09375 7.57292 4.65625C8.01042 4.21875 8.54167 4 9.16667 4C9.79167 4 10.3229 4.21875 10.7604 4.65625C11.1979 5.09375 11.4167 5.625 11.4167 6.25C11.4167 6.875 11.1979 7.40625 10.7604 7.84375C10.3229 8.28125 9.79167 8.5 9.16667 8.5ZM9.16667 12.5C7.13889 12.5 5.29167 11.934 3.625 10.8021C1.95833 9.67014 0.75 8.15278 0 6.25C0.75 4.34722 1.95833 2.82986 3.625 1.69792C5.29167 0.565972 7.13889 0 9.16667 0C11.1944 0 13.0417 0.565972 14.7083 1.69792C16.375 2.82986 17.5833 4.34722 18.3333 6.25C17.5833 8.15278 16.375 9.67014 14.7083 10.8021C13.0417 11.934 11.1944 12.5 9.16667 12.5ZM9.16667 10.8333C10.7361 10.8333 12.1771 10.4201 13.4896 9.59375C14.8021 8.76736 15.8056 7.65278 16.5 6.25C15.8056 4.84722 14.8021 3.73264 13.4896 2.90625C12.1771 2.07986 10.7361 1.66667 9.16667 1.66667C7.59722 1.66667 6.15625 2.07986 4.84375 2.90625C3.53125 3.73264 2.52778 4.84722 1.83333 6.25C2.52778 7.65278 3.53125 8.76736 4.84375 9.59375C6.15625 10.4201 7.59722 10.8333 9.16667 10.8333Z" fill="#444653"/>
                </svg>
            </button>
            </div>
        </div>
        <!--
        <div class="checkbox-row">
            <label class="checkbox-label">
            <input type="checkbox" id="remember" name="remember">
            <span class="checkbox-box"></span>
            <span class="checkbox-text">Ingat saya di perangkat ini</span>
            </label>
        </div>
        -->
        <button type="submit" class="submit-button">
            Masuk ke Portal
            <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M9.13125 6.75H0V5.25H9.13125L4.93125 1.05L6 0L12 6L6 12L4.93125 10.95L9.13125 6.75Z" fill="white"/>
            </svg>
        </button>

        <div class="divider"></div>
        </form>
    </div>
  </main>

    @vite(['resources/js/auth.js'])
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        const forgotBtn = document.getElementById('btn-forgot-password');
        if (forgotBtn) {
          forgotBtn.addEventListener('click', function (e) {
            e.preventDefault();

            if (typeof Swal === 'undefined') {
              const email = prompt('Masukkan alamat email akun Anda:');
              if (email) submitForgotPassword(email);
              return;
            }

            Swal.fire({
              title: 'Lupa Kata Sandi?',
              text: 'Masukkan alamat email akun Anda untuk menerima kata sandi baru:',
              input: 'email',
              inputPlaceholder: 'nama@domain.com',
              showCancelButton: true,
              confirmButtonText: 'Kirim Kata Sandi Baru',
              cancelButtonText: 'Batal',
              confirmButtonColor: '#1e40af',
              cancelButtonColor: '#6c757d',
              showLoaderOnConfirm: true,
              preConfirm: function (email) {
                if (!email) {
                  Swal.showValidationMessage('Alamat email harus diisi');
                  return false;
                }
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                return fetch('{{ route('password.forgot') }}', {
                  method: 'POST',
                  headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                  },
                  body: JSON.stringify({ email: email })
                })
                .then(function (response) {
                  return response.json().then(function (data) {
                    if (!response.ok) {
                      throw new Error(data.message || 'Terjadi kesalahan saat memproses.');
                    }
                    return data;
                  });
                })
                .catch(function (error) {
                  Swal.showValidationMessage(error.message);
                });
              },
              allowOutsideClick: function () { return !Swal.isLoading(); }
            }).then(function (result) {
              if (result.isConfirmed && result.value) {
                Swal.fire({
                  icon: 'success',
                  title: 'Email Terkirim!',
                  html: `
                    <p style="margin-bottom: 10px; font-size: 14px; color: #424752;">
                      ${result.value.message}
                    </p>
                    <div style="background-color: #fffbeb; border: 1px solid #fef3c7; border-left: 4px solid #f59e0b; border-radius: 6px; padding: 10px 12px; text-align: left; font-size: 13px; color: #92400e; line-height: 1.4;">
                      <strong>Catatan:</strong> Jika email belum muncul di Kotak Masuk (Inbox), silakan periksa folder <strong>Spam</strong> atau <strong>Junk</strong>.
                    </div>
                  `,
                  confirmButtonColor: '#1e40af',
                  confirmButtonText: 'Mengerti'
                });
              }
            });
          });
        }
      });
    </script>
</body>
</html>