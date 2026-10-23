{{--
    Profil UKM — versi responsif (fluid).

    Breakpoint:
      >= 1180px : form (2/3) + kartu dosen pembina (1/3) berdampingan
      >= 1024px : sidebar tetap di kiri
      <  1024px : sidebar jadi drawer (tombol menu di topbar)
      <   640px : nama user di topbar disembunyikan, avatar profil menumpuk vertikal
      <   480px : chip semester disembunyikan, padding diperkecil

    Pastikan layout induk punya:
      <meta name="viewport" content="width=device-width, initial-scale=1">
--}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;700&family=Plus+Jakarta+Sans:wght@700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('css/admin_ukm/profil_ukm.css') }}">


<div class="ukm-app" id="ukmApp">

    {{-- ═════════ SIDEBAR ═════════ --}}
    <aside class="ukm-sidebar" id="ukmSidebar" aria-label="Navigasi utama">
        <div class="ukm-sidebar__scroll">
            <div class="ukm-brand">
                <div class="ukm-brand__icon"><svg aria-hidden="true" focusable="false" width="19" height="19" viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2.75 18.3333C2.24583 18.3333 1.81424 18.1538 1.45521 17.7948C1.09618 17.4358 0.916667 17.0042 0.916667 16.5V6.16458C0.641667 5.99653 0.420139 5.77882 0.252083 5.51146C0.0840278 5.2441 0 4.93472 0 4.58333V1.83333C0 1.32917 0.179514 0.897569 0.538542 0.538542C0.897569 0.179514 1.32917 0 1.83333 0H16.5C17.0042 0 17.4358 0.179514 17.7948 0.538542C18.1538 0.897569 18.3333 1.32917 18.3333 1.83333V4.58333C18.3333 4.93472 18.2493 5.2441 18.0812 5.51146C17.9132 5.77882 17.6917 5.99653 17.4167 6.16458V16.5C17.4167 17.0042 17.2372 17.4358 16.8781 17.7948C16.5191 18.1538 16.0875 18.3333 15.5833 18.3333H2.75V18.3333M2.75 6.41667V16.5V16.5V16.5H15.5833V16.5V16.5V6.41667H2.75V6.41667M1.83333 4.58333H16.5V4.58333V4.58333V1.83333V1.83333V1.83333H1.83333V1.83333V1.83333V4.58333V4.58333V4.58333V4.58333M6.41667 11H11.9167V9.16667H6.41667V11V11M9.16667 11.4583V11.4583V11.4583V11.4583V11.4583V11.4583V11.4583V11.4583V11.4583V11.4583" fill="#DDE1FF"/></svg></div>
                <div>
                    <div class="ukm-brand__name">INVENTA</div>
                    <div class="ukm-brand__role">ADMIN UKM</div>
                </div>
            </div>

            <div class="ukm-navlabel">MANAJEMEN OPERASIONAL</div>
            <nav class="ukm-nav">
                <a class="ukm-link" href="{{ route('dashboard_admin_ukm') }}">
                    <span class="ukm-link__main"><svg aria-hidden="true" focusable="false" width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8.33333 16.6667C7.18056 16.6667 6.09722 16.4479 5.08333 16.0104C4.06944 15.5729 3.1875 14.9792 2.4375 14.2292C1.6875 13.4792 1.09375 12.5972 0.65625 11.5833C0.21875 10.5694 0 9.48611 0 8.33333C0 7.18056 0.21875 6.09722 0.65625 5.08333C1.09375 4.06944 1.6875 3.1875 2.4375 2.4375C3.1875 1.6875 4.06944 1.09375 5.08333 0.65625C6.09722 0.21875 7.18056 0 8.33333 0C9.23611 0 10.0903 0.131944 10.8958 0.395833C11.7014 0.659722 12.4444 1.02778 13.125 1.5L11.9167 2.72917C11.3889 2.39583 10.8264 2.13542 10.2292 1.94792C9.63194 1.76042 9 1.66667 8.33333 1.66667C6.48611 1.66667 4.91319 2.31597 3.61458 3.61458C2.31597 4.91319 1.66667 6.48611 1.66667 8.33333C1.66667 10.1806 2.31597 11.7535 3.61458 13.0521C4.91319 14.3507 6.48611 15 8.33333 15C10.1806 15 11.7535 14.3507 13.0521 13.0521C14.3507 11.7535 15 10.1806 15 8.33333C15 8.08333 14.9861 7.83333 14.9583 7.58333C14.9306 7.33333 14.8889 7.09028 14.8333 6.85417L16.1875 5.5C16.3403 5.94444 16.4583 6.40278 16.5417 6.875C16.625 7.34722 16.6667 7.83333 16.6667 8.33333C16.6667 9.48611 16.4479 10.5694 16.0104 11.5833C15.5729 12.5972 14.9792 13.4792 14.2292 14.2292C13.4792 14.9792 12.5972 15.5729 11.5833 16.0104C10.5694 16.4479 9.48611 16.6667 8.33333 16.6667V16.6667M7.16667 12.1667L3.625 8.625L4.79167 7.45833L7.16667 9.83333L15.5 1.47917L16.6667 2.64583L7.16667 12.1667V12.1667" fill="#DDE1FF"/></svg><span>Antrian<br>Approval</span></span>
                    <span class="ukm-badge">3 Pending</span>
                </a>
                <a class="ukm-link" href="{{ route('peminjaman_aktif') }}">
                    <span class="ukm-link__main"><svg aria-hidden="true" focusable="false" width="15" height="17" viewBox="0 0 15 17" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.66667 16.6667C1.20833 16.6667 0.815972 16.5035 0.489583 16.1771C0.163194 15.8507 0 15.4583 0 15V3.33333C0 2.875 0.163194 2.48264 0.489583 2.15625C0.815972 1.82986 1.20833 1.66667 1.66667 1.66667H5.16667C5.34722 1.16667 5.64931 0.763889 6.07292 0.458333C6.49653 0.152778 6.97222 0 7.5 0C8.02778 0 8.50347 0.152778 8.92708 0.458333C9.35069 0.763889 9.65278 1.16667 9.83333 1.66667H13.3333C13.7917 1.66667 14.184 1.82986 14.5104 2.15625C14.8368 2.48264 15 2.875 15 3.33333V15C15 15.4583 14.8368 15.8507 14.5104 16.1771C14.184 16.5035 13.7917 16.6667 13.3333 16.6667H1.66667V16.6667M1.66667 15H13.3333V15V15V3.33333V3.33333V3.33333H1.66667V3.33333V3.33333V15V15V15V15M3.33333 13.3333H9.16667V11.6667H3.33333V13.3333V13.3333M3.33333 10H11.6667V8.33333H3.33333V10V10M3.33333 6.66667H11.6667V5H3.33333V6.66667V6.66667M7.5 2.70833C7.68056 2.70833 7.82986 2.64931 7.94792 2.53125C8.06597 2.41319 8.125 2.26389 8.125 2.08333C8.125 1.90278 8.06597 1.75347 7.94792 1.63542C7.82986 1.51736 7.68056 1.45833 7.5 1.45833C7.31944 1.45833 7.17014 1.51736 7.05208 1.63542C6.93403 1.75347 6.875 1.90278 6.875 2.08333C6.875 2.26389 6.93403 2.41319 7.05208 2.53125C7.17014 2.64931 7.31944 2.70833 7.5 2.70833V2.70833M1.66667 15V15V15V3.33333V3.33333V3.33333V3.33333V3.33333V3.33333V15V15V15V15V15" fill="#DDE1FF"/></svg><span>Peminjaman Aktif</span></span>
                </a>
                <a class="ukm-link" href="{{ route('manajemen_inventaris') }}">
                    <span class="ukm-link__main"><svg aria-hidden="true" focusable="false" width="17" height="14" viewBox="0 0 17 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.66667 5V5V5V5V5V5V5V5V5V5V5V5V5V5V5V5V5V5V5V5V5V5M1.66667 13.3333C1.20833 13.3333 0.815972 13.1701 0.489583 12.8438C0.163194 12.5174 0 12.125 0 11.6667V1.66667C0 1.20833 0.163194 0.815972 0.489583 0.489583C0.815972 0.163194 1.20833 0 1.66667 0H15C15.4583 0 15.8507 0.163194 16.1771 0.489583C16.5035 0.815972 16.6667 1.20833 16.6667 1.66667H1.66667V1.66667V1.66667V11.6667V11.6667V11.6667H3.33333V13.3333H1.66667V13.3333M15 11.6667V5V5V5H11.6667V5V5V11.6667V11.6667V11.6667H15V11.6667V11.6667V11.6667M11.25 13.3333C10.9028 13.3333 10.6076 13.2118 10.3646 12.9688C10.1215 12.7257 10 12.4306 10 12.0833V4.58333C10 4.23611 10.1215 3.94097 10.3646 3.69792C10.6076 3.45486 10.9028 3.33333 11.25 3.33333H15.4167C15.7639 3.33333 16.059 3.45486 16.3021 3.69792C16.5451 3.94097 16.6667 4.23611 16.6667 4.58333V12.0833C16.6667 12.4306 16.5451 12.7257 16.3021 12.9688C16.059 13.2118 15.7639 13.3333 15.4167 13.3333H11.25V13.3333M13.3333 7.08333C13.5139 7.08333 13.6632 7.02083 13.7812 6.89583C13.8993 6.77083 13.9583 6.625 13.9583 6.45833C13.9583 6.27778 13.8993 6.12847 13.7812 6.01042C13.6632 5.89236 13.5139 5.83333 13.3333 5.83333C13.1667 5.83333 13.0208 5.89236 12.8958 6.01042C12.7708 6.12847 12.7083 6.27778 12.7083 6.45833C12.7083 6.625 12.7708 6.77083 12.8958 6.89583C13.0208 7.02083 13.1667 7.08333 13.3333 7.08333V7.08333M5.41667 13.3333L5 11.875C4.73611 11.6389 4.53125 11.3611 4.38542 11.0417C4.23958 10.7222 4.16667 10.375 4.16667 10C4.16667 9.625 4.23958 9.27778 4.38542 8.95833C4.53125 8.63889 4.73611 8.36111 5 8.125L5.41667 6.66667H7.91667L8.33333 8.125C8.59722 8.36111 8.80208 8.63889 8.94792 8.95833C9.09375 9.27778 9.16667 9.625 9.16667 10C9.16667 10.375 9.09375 10.7222 8.94792 11.0417C8.80208 11.3611 8.59722 11.6389 8.33333 11.875L7.91667 13.3333H5.41667V13.3333M6.66667 11.25C7.02778 11.25 7.32639 11.1285 7.5625 10.8854C7.79861 10.6424 7.91667 10.3472 7.91667 10C7.91667 9.65278 7.79167 9.35764 7.54167 9.11458C7.29167 8.87153 7 8.75 6.66667 8.75C6.33333 8.75 6.04167 8.86806 5.79167 9.10417C5.54167 9.34028 5.41667 9.63889 5.41667 10C5.41667 10.3611 5.53472 10.6597 5.77083 10.8958C6.00694 11.1319 6.30556 11.25 6.66667 11.25V11.25M13.3333 8.33333V8.33333V8.33333V8.33333V8.33333V8.33333V8.33333V8.33333V8.33333V8.33333V8.33333V8.33333V8.33333V8.33333" fill="#DDE1FF"/></svg><span>Manajemen Inventaris</span></span>
                </a>

                <div class="ukm-nav__rule" role="presentation"></div>
            </nav>

            <div class="ukm-navlabel">ORGANISASI</div>
            <nav class="ukm-nav">
                <a class="ukm-link is-active" href="{{ route('profil_ukm') }}" aria-current="page">
                    <span class="ukm-link__main"><svg aria-hidden="true" focusable="false" width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.66667 15V10H8.33333V11.6667H15V13.3333H8.33333V15H6.66667V15M0 13.3333V11.6667H5V13.3333H0V13.3333M3.33333 10V8.33333H0V6.66667H3.33333V5H5V10H3.33333V10M6.66667 8.33333V6.66667H15V8.33333H6.66667V8.33333M10 5V0H11.6667V1.66667H15V3.33333H11.6667V5H10V5M0 3.33333V1.66667H8.33333V3.33333H0V3.33333" fill="#DDE1FF"/></svg><span>Profil UKM &amp; Pengaturan</span></span>
                </a>
            </nav>
        </div>

        <div class="ukm-sidebar__foot">
            <div class="ukm-me">
                <div class="ukm-me__avatar">SA</div>
                <div class="ukm-me__text">
                    <div class="ukm-me__name">Admin UKM</div>
                    <div class="ukm-me__status"><span class="ukm-me__dot"></span><span>Aktif</span></div>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="ukm-me__form">
                    @csrf
                    <button type="submit" class="ukm-me__logout" aria-label="Keluar"><svg aria-hidden="true" focusable="false" width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.5 13.5C1.0875 13.5 0.734375 13.3531 0.440625 13.0594C0.146875 12.7656 0 12.4125 0 12V1.5C0 1.0875 0.146875 0.734375 0.440625 0.440625C0.734375 0.146875 1.0875 0 1.5 0H6.75V1.5H1.5V1.5V1.5V12V12V12H6.75V13.5H1.5V13.5M9.75 10.5L8.71875 9.4125L10.6313 7.5H4.5V6H10.6313L8.71875 4.0875L9.75 3L13.5 6.75L9.75 10.5V10.5" fill="#B8C4FF"/></svg></button>
                </form>
            </div>
        </div>
    </aside>

    <div class="ukm-backdrop" data-ukm-nav-close aria-hidden="true"></div>

    {{-- ═════════ KONTEN ═════════ --}}
    <div class="ukm-content">

        <header class="ukm-topbar">
            <div class="ukm-topbar__left">
                <button type="button" class="ukm-menu-btn" data-ukm-nav-toggle
                        aria-label="Buka menu" aria-controls="ukmSidebar" aria-expanded="false">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true" focusable="false">
                        <path d="M3 5h14M3 10h14M3 15h14" stroke="#131B2E" stroke-width="1.75" stroke-linecap="round"/>
                    </svg>
                </button>
                <span class="ukm-divider" aria-hidden="true"></span>
                <button type="button" class="ukm-chip">
                    <svg aria-hidden="true" focusable="false" width="15" height="14" viewBox="0 0 15 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.5 10.875C8.4375 10.875 9.23438 10.5469 9.89062 9.89062C10.5469 9.23438 10.875 8.4375 10.875 7.5C10.875 6.5625 10.5469 5.76562 9.89062 5.10938C9.23438 4.45312 8.4375 4.125 7.5 4.125C6.5625 4.125 5.76562 4.45312 5.10938 5.10938C4.45312 5.76562 4.125 6.5625 4.125 7.5C4.125 8.4375 4.45312 9.23438 5.10938 9.89062C5.76562 10.5469 6.5625 10.875 7.5 10.875V10.875M7.5 9.375C6.975 9.375 6.53125 9.19375 6.16875 8.83125C5.80625 8.46875 5.625 8.025 5.625 7.5C5.625 6.975 5.80625 6.53125 6.16875 6.16875C6.53125 5.80625 6.975 5.625 7.5 5.625C8.025 5.625 8.46875 5.80625 8.83125 6.16875C9.19375 6.53125 9.375 6.975 9.375 7.5C9.375 8.025 9.19375 8.46875 8.83125 8.83125C8.46875 9.19375 8.025 9.375 7.5 9.375V9.375M1.5 13.5C1.0875 13.5 0.734375 13.3531 0.440625 13.0594C0.146875 12.7656 0 12.4125 0 12V3C0 2.5875 0.146875 2.23438 0.440625 1.94062C0.734375 1.64687 1.0875 1.5 1.5 1.5H3.8625L5.25 0H9.75L11.1375 1.5H13.5C13.9125 1.5 14.2656 1.64687 14.5594 1.94062C14.8531 2.23438 15 2.5875 15 3V12C15 12.4125 14.8531 12.7656 14.5594 13.0594C14.2656 13.3531 13.9125 13.5 13.5 13.5H1.5V13.5M1.5 12H13.5V12V12V3V3V3H10.4625L9.09375 1.5H5.90625L4.5375 3H1.5V3V3V12V12V12V12M7.5 7.5V7.5V7.5V7.5V7.5V7.5V7.5V7.5V7.5V7.5V7.5V7.5V7.5V7.5V7.5V7.5V7.5V7.5" fill="#00288E"/></svg>
                    <span class="ukm-chip__label">UKM Fotografi &amp; Videografi</span>
                    <svg aria-hidden="true" focusable="false" width="8" height="5" viewBox="0 0 8 5" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4 4.93333L0 0.933333L0.933333 0L4 3.06667L7.06667 0L8 0.933333L4 4.93333V4.93333" fill="#444653"/></svg>
                </button>
            </div>

            <div class="ukm-topbar__right">
                <div class="ukm-chip ukm-chip--term">
                    <svg aria-hidden="true" focusable="false" width="15" height="12" viewBox="0 0 15 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.33333 12L2.66667 9.46667V5.46667L0 4L7.33333 0L14.6667 4V9.33333H13.3333V4.73333L12 5.46667V9.46667L7.33333 12V12M7.33333 6.46667L11.9 4L7.33333 1.53333L2.76667 4L7.33333 6.46667V6.46667M7.33333 10.4833L10.6667 8.68333V6.16667L7.33333 8L4 6.16667V8.68333L7.33333 10.4833V10.4833M7.33333 6.46667V6.46667V6.46667V6.46667V6.46667V6.46667M7.33333 7.96667V7.96667V7.96667V7.96667V7.96667V7.96667V7.96667V7.96667V7.96667V7.96667M7.33333 7.96667V7.96667V7.96667V7.96667V7.96667V7.96667V7.96667V7.96667V7.96667V7.96667" fill="#444653"/></svg>
                    <span class="ukm-chip__label">2026/2027 Gasal</span>
                </div>
                <div class="ukm-user">
                    <div class="ukm-user__meta">
                        <div class="ukm-user__name">Achmad Hanafi</div>
                        <div class="ukm-user__role">Admin UKM</div>
                    </div>
                    <div class="ukm-user__avatar"><svg aria-hidden="true" focusable="false" width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 6C5.175 6 4.46875 5.70625 3.88125 5.11875C3.29375 4.53125 3 3.825 3 3C3 2.175 3.29375 1.46875 3.88125 0.88125C4.46875 0.29375 5.175 0 6 0C6.825 0 7.53125 0.29375 8.11875 0.88125C8.70625 1.46875 9 2.175 9 3C9 3.825 8.70625 4.53125 8.11875 5.11875C7.53125 5.70625 6.825 6 6 6V6M0 12V9.9C0 9.475 0.109375 9.08437 0.328125 8.72812C0.546875 8.37187 0.8375 8.1 1.2 7.9125C1.975 7.525 2.7625 7.23438 3.5625 7.04063C4.3625 6.84688 5.175 6.75 6 6.75C6.825 6.75 7.6375 6.84688 8.4375 7.04063C9.2375 7.23438 10.025 7.525 10.8 7.9125C11.1625 8.1 11.4531 8.37187 11.6719 8.72812C11.8906 9.08437 12 9.475 12 9.9V12H0V12M1.5 10.5H10.5V9.9C10.5 9.7625 10.4656 9.6375 10.3969 9.525C10.3281 9.4125 10.2375 9.325 10.125 9.2625C9.45 8.925 8.76875 8.67188 8.08125 8.50313C7.39375 8.33438 6.7 8.25 6 8.25C5.3 8.25 4.60625 8.33438 3.91875 8.50313C3.23125 8.67188 2.55 8.925 1.875 9.2625C1.7625 9.325 1.67188 9.4125 1.60312 9.525C1.53437 9.6375 1.5 9.7625 1.5 9.9V10.5V10.5M6 4.5C6.4125 4.5 6.76562 4.35312 7.05937 4.05937C7.35312 3.76562 7.5 3.4125 7.5 3C7.5 2.5875 7.35312 2.23438 7.05937 1.94062C6.76562 1.64687 6.4125 1.5 6 1.5C5.5875 1.5 5.23438 1.64687 4.94063 1.94062C4.64688 2.23438 4.5 2.5875 4.5 3C4.5 3.4125 4.64688 3.76562 4.94063 4.05937C5.23438 4.35312 5.5875 4.5 6 4.5V4.5M6 3V3V3V3V3V3V3V3V3V3M6 10.5V10.5V10.5V10.5V10.5V10.5V10.5V10.5V10.5V10.5V10.5V10.5V10.5" fill="white"/></svg></div>
                </div>
            </div>
        </header>

        <main class="ukm-main">
            <div class="ukm-container">

                <div class="ukm-pagehead">
                    <h1 class="ukm-pagehead__title">Profil UKM</h1>
                    <button type="button" class="ukm-btn">
                        <svg aria-hidden="true" focusable="false" width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M13.5 3V12C13.5 12.4125 13.3531 12.7656 13.0594 13.0594C12.7656 13.3531 12.4125 13.5 12 13.5H1.5C1.0875 13.5 0.734375 13.3531 0.440625 13.0594C0.146875 12.7656 0 12.4125 0 12V1.5C0 1.0875 0.146875 0.734375 0.440625 0.440625C0.734375 0.146875 1.0875 0 1.5 0H10.5L13.5 3V3M12 3.6375L9.8625 1.5H1.5V1.5V1.5V12V12V12H12V12V12V3.6375V3.6375M6.75 11.25C7.375 11.25 7.90625 11.0312 8.34375 10.5938C8.78125 10.1562 9 9.625 9 9C9 8.375 8.78125 7.84375 8.34375 7.40625C7.90625 6.96875 7.375 6.75 6.75 6.75C6.125 6.75 5.59375 6.96875 5.15625 7.40625C4.71875 7.84375 4.5 8.375 4.5 9C4.5 9.625 4.71875 10.1562 5.15625 10.5938C5.59375 11.0312 6.125 11.25 6.75 11.25V11.25M2.25 5.25H9V2.25H2.25V5.25V5.25M1.5 3.6375V12V12V12V12V12V12V1.5V1.5V1.5V1.5V3.6375V3.6375" fill="white"/></svg>
                        <span>Edit Profil</span>
                    </button>
                </div>

                <div class="ukm-stack">

                    {{-- Banner + identitas --}}
                    <section class="ukm-card ukm-profile">
                        <div class="ukm-banner">
                            <img src="{{ asset('images/ukm-banner.png') }}"
                                 alt="Foto Sampul UKM"
                                 class="ukm-banner__img">
                            <button type="button" class="ukm-banner__edit" aria-label="Ganti foto sampul">
                                <svg aria-hidden="true" focusable="false" width="14" height="12" viewBox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.66667 9.66667C7.5 9.66667 8.20833 9.375 8.79167 8.79167C9.375 8.20833 9.66667 7.5 9.66667 6.66667C9.66667 5.83333 9.375 5.125 8.79167 4.54167C8.20833 3.95833 7.5 3.66667 6.66667 3.66667C5.83333 3.66667 5.125 3.95833 4.54167 4.54167C3.95833 5.125 3.66667 5.83333 3.66667 6.66667C3.66667 7.5 3.95833 8.20833 4.54167 8.79167C5.125 9.375 5.83333 9.66667 6.66667 9.66667V9.66667M6.66667 8.33333C6.2 8.33333 5.80556 8.17222 5.48333 7.85C5.16111 7.52778 5 7.13333 5 6.66667C5 6.2 5.16111 5.80556 5.48333 5.48333C5.80556 5.16111 6.2 5 6.66667 5C7.13333 5 7.52778 5.16111 7.85 5.48333C8.17222 5.80556 8.33333 6.2 8.33333 6.66667C8.33333 7.13333 8.17222 7.52778 7.85 7.85C7.52778 8.17222 7.13333 8.33333 6.66667 8.33333V8.33333M1.33333 12C0.966667 12 0.652778 11.8694 0.391667 11.6083C0.130556 11.3472 0 11.0333 0 10.6667V2.66667C0 2.3 0.130556 1.98611 0.391667 1.725C0.652778 1.46389 0.966667 1.33333 1.33333 1.33333H3.43333L4.66667 0H8.66667L9.9 1.33333H12C12.3667 1.33333 12.6806 1.46389 12.9417 1.725C13.2028 1.98611 13.3333 2.3 13.3333 2.66667V10.6667C13.3333 11.0333 13.2028 11.3472 12.9417 11.6083C12.6806 11.8694 12.3667 12 12 12H1.33333V12M1.33333 10.6667H12V10.6667V10.6667V2.66667V2.66667V2.66667H9.3L8.08333 1.33333H5.25L4.03333 2.66667H1.33333V2.66667V2.66667V10.6667V10.6667V10.6667V10.6667M6.66667 6.66667V6.66667V6.66667V6.66667V6.66667V6.66667V6.66667V6.66667V6.66667V6.66667V6.66667V6.66667V6.66667V6.66667V6.66667V6.66667V6.66667V6.66667" fill="#131B2E"/></svg>
                                <span>Ganti Foto Sampul</span>
                            </button>
                            <div class="ukm-banner__loc">
                                <svg aria-hidden="true" focusable="false" width="12" height="11" viewBox="0 0 12 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0 10.5V0H5.83333V2.33333H11.6667V10.5H0V10.5M1.16667 9.33333H2.33333V8.16667H1.16667V9.33333V9.33333M1.16667 7H2.33333V5.83333H1.16667V7V7M1.16667 4.66667H2.33333V3.5H1.16667V4.66667V4.66667M1.16667 2.33333H2.33333V1.16667H1.16667V2.33333V2.33333M3.5 9.33333H4.66667V8.16667H3.5V9.33333V9.33333M3.5 7H4.66667V5.83333H3.5V7V7M3.5 4.66667H4.66667V3.5H3.5V4.66667V4.66667M3.5 2.33333H4.66667V1.16667H3.5V2.33333V2.33333M5.83333 9.33333H10.5V3.5H5.83333V4.66667H7V5.83333H5.83333V7H7V8.16667H5.83333V9.33333V9.33333M8.16667 5.83333V4.66667H9.33333V5.83333H8.16667V5.83333M8.16667 8.16667V7H9.33333V8.16667H8.16667V8.16667" fill="#6FFBBE"/></svg>
                                <span>Gedung PKM Lt. 2 - Studio Kreatif</span>
                            </div>
                        </div>

                        <div class="ukm-identity">
                            <div class="ukm-identity__row">
                                <div class="ukm-avatar">
                                    <div class="ukm-avatar__frame">
                                        <div class="ukm-avatar__inner">
                                            <img src="{{ asset('images/ukm-banner.png') }}"
                                                 alt="Foto Profil UKM"
                                                 class="ukm-avatar__photo">
                                        </div>
                                    </div>
                                    <div class="ukm-avatar__badge" title="Terverifikasi"><svg aria-hidden="true" focusable="false" width="13" height="13" viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4.43333 12.25L3.325 10.3833L1.225 9.91667L1.42917 7.75833L0 6.125L1.42917 4.49167L1.225 2.33333L3.325 1.86667L4.43333 0L6.41667 0.845833L8.4 0L9.50833 1.86667L11.6083 2.33333L11.4042 4.49167L12.8333 6.125L11.4042 7.75833L11.6083 9.91667L9.50833 10.3833L8.4 12.25L6.41667 11.4042L4.43333 12.25V12.25M5.80417 8.19583L9.1 4.9L8.28333 4.05417L5.80417 6.53333L4.55 5.30833L3.73333 6.125L5.80417 8.19583V8.19583" fill="white"/></svg></div>
                                </div>

                                <div class="ukm-identity__info">
                                    <br>
                                    <h2 class="ukm-identity__name">UKM Fotografi &amp; Videografi</h2>
                                    <div class="ukm-meta">
                                        <span class="ukm-meta__item"><svg aria-hidden="true" focusable="false" width="10" height="14" viewBox="0 0 10 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4.66667 9.65C5.76667 8.76111 6.59722 7.90556 7.15833 7.08333C7.71944 6.26111 8 5.48889 8 4.76667C8 3.76667 7.68889 2.94444 7.06667 2.3C6.44444 1.65556 5.64444 1.33333 4.66667 1.33333C3.68889 1.33333 2.88889 1.65556 2.26667 2.3C1.64444 2.94444 1.33333 3.76667 1.33333 4.76667C1.33333 5.48889 1.61389 6.26111 2.175 7.08333C2.73611 7.90556 3.56667 8.76111 4.66667 9.65V9.65M4.66667 11.3333C3.1 10.1778 1.93056 9.05556 1.15833 7.96667C0.386111 6.87778 0 5.81111 0 4.76667C0 3.37778 0.433333 2.23611 1.3 1.34167C2.16667 0.447222 3.28889 0 4.66667 0C6.04444 0 7.16667 0.447222 8.03333 1.34167C8.9 2.23611 9.33333 3.37778 9.33333 4.76667C9.33333 5.81111 8.94722 6.87778 8.175 7.96667C7.40278 9.05556 6.23333 10.1778 4.66667 11.3333V11.3333M4.66667 6C5.03333 6 5.34722 5.86944 5.60833 5.60833C5.86944 5.34722 6 5.03333 6 4.66667C6 4.3 5.86944 3.98611 5.60833 3.725C5.34722 3.46389 5.03333 3.33333 4.66667 3.33333C4.3 3.33333 3.98611 3.46389 3.725 3.725C3.46389 3.98611 3.33333 4.3 3.33333 4.66667C3.33333 5.03333 3.46389 5.34722 3.725 5.60833C3.98611 5.86944 4.3 6 4.66667 6V6M0 13.3333V12H9.33333V13.3333H0V13.3333M4.66667 4.66667V4.66667V4.66667V4.66667V4.66667V4.66667V4.66667V4.66667V4.66667V4.66667" fill="#00288E"/></svg><span>PKM Lt. 2 R.204</span></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- Form + dosen pembina --}}
                    <div class="ukm-grid">
                        <section class="ukm-card ukm-form">
                            <div class="ukm-field">
                                <div class="ukm-field__label">Deskripsi Singkat Profil &amp; Ruang Lingkup Peminjaman</div>
                                <div class="ukm-textarea">UKM Fotografi &amp; Videografi berfokus pada pengembangan literasi visual, sinematografi mahasiswa, serta pengelolaan laboratorium foto kampus. Fasilitas kamera mirrorless, lensa premium, stabilizer, dan lighting rig dipinjamkan dengan prioritas kepanitiaan ormawa kampus serta karya tugas akhir anggota internal bersertifikasi penanganan alat.</div>
                            </div>
                        </section>

                        <section class="ukm-card ukm-side">
                            <div class="ukm-side__title">Dosen Pembina UKM</div>
                            <div class="ukm-person">
                                <div class="ukm-person__avatar">HW</div>
                                <div class="ukm-person__text">
                                    <div class="ukm-person__name">Dr. Ir. Hendra Wijaya, M.Sn.</div>
                                    <div class="ukm-person__nip">NIP: 198104122005011003</div>
                                    <div class="ukm-person__unit">Fakultas Seni Rupa &amp; Desain</div>
                                </div>
                            </div>

                            <div class="ukm-stats">
                                <div class="ukm-stat">
                                    <div class="ukm-stat__label">Total Aset Aktif</div>
                                    <div class="ukm-stat__value">48</div>
                                    <div class="ukm-stat__hint">Tercatat di sistem</div>
                                </div>
                            </div>
                        </section>
                    </div>

                </div>
            </div>
        </main>
    </div>
</div>

<script 
src="{{ asset('js/admin_ukm/profil_ukm.js') }}" defer>
</script>