<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Manajemen Akun Admin UKM | INVENTA</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="{{ asset('css/admin_apk/manajemen_admin.css') }}">

</head>
<body>
  <a class="skip-link" href="#konten">Lewati ke konten utama</a>

  <!-- ================= SIDEBAR ================= -->
  <aside class="sidebar" id="sidebar" aria-label="Navigasi utama">
    <div class="sidebar__top">
      <div class="brand">
        <div class="brand__logo"><svg class="icon" width="19" height="19" viewBox="0 0 19 19" fill="currentColor" aria-hidden="true" focusable="false"><path d="M2.75 18.3333C2.24583 18.3333 1.81424 18.1538 1.45521 17.7948C1.09618 17.4358 0.916667 17.0042 0.916667 16.5V6.16458C0.641667 5.99653 0.420139 5.77882 0.252083 5.51146C0.0840278 5.2441 0 4.93472 0 4.58333V1.83333C0 1.32917 0.179514 0.897569 0.538542 0.538542C0.897569 0.179514 1.32917 0 1.83333 0H16.5C17.0042 0 17.4358 0.179514 17.7948 0.538542C18.1538 0.897569 18.3333 1.32917 18.3333 1.83333V4.58333C18.3333 4.93472 18.2493 5.2441 18.0812 5.51146C17.9132 5.77882 17.6917 5.99653 17.4167 6.16458V16.5C17.4167 17.0042 17.2372 17.4358 16.8781 17.7948C16.5191 18.1538 16.0875 18.3333 15.5833 18.3333H2.75V18.3333M2.75 6.41667V16.5V16.5V16.5H15.5833V16.5V16.5V6.41667H2.75V6.41667M1.83333 4.58333H16.5V4.58333V4.58333V1.83333V1.83333V1.83333H1.83333V1.83333V1.83333V4.58333V4.58333V4.58333V4.58333M6.41667 11H11.9167V9.16667H6.41667V11V11M9.16667 11.4583V11.4583V11.4583V11.4583V11.4583V11.4583V11.4583V11.4583V11.4583V11.4583"/></svg></div>
        <div class="brand__text">
          <div class="brand__name">INVENTA</div>
          <div class="brand__role">Admin Aplikasi</div>
        </div>
        <button type="button" class="sidebar__close" data-nav-close aria-label="Tutup menu">
          <svg class="icon" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M3 3l10 10M13 3L3 13"/></svg>
        </button>
      </div>

      <p class="nav__label">Menu Utama</p>

      <nav class="nav" aria-label="Menu utama">
        <details class="nav__group" open>
          <summary class="nav__summary">
            <svg class="icon" width="15" height="15" viewBox="0 0 15 15" fill="currentColor" aria-hidden="true" focusable="false"><path d="M7.5 15C5.40278 15 3.62847 14.6771 2.17708 14.0312C0.725694 13.3854 0 12.5972 0 11.6667V3.33333C0 2.41667 0.732639 1.63194 2.19792 0.979167C3.66319 0.326389 5.43056 0 7.5 0C9.56944 0 11.3368 0.326389 12.8021 0.979167C14.2674 1.63194 15 2.41667 15 3.33333V11.6667C15 12.5972 14.2743 13.3854 12.8229 14.0312C11.3715 14.6771 9.59722 15 7.5 15V15M7.5 5.02083C8.73611 5.02083 9.97917 4.84375 11.2292 4.48958C12.4792 4.13542 13.1806 3.75694 13.3333 3.35417C13.1806 2.95139 12.4826 2.56944 11.2396 2.20833C9.99653 1.84722 8.75 1.66667 7.5 1.66667C6.23611 1.66667 4.99653 1.84375 3.78125 2.19792C2.56597 2.55208 1.86111 2.9375 1.66667 3.35417C1.86111 3.77083 2.56597 4.15278 3.78125 4.5C4.99653 4.84722 6.23611 5.02083 7.5 5.02083V5.02083M7.5 9.16667C8.08333 9.16667 8.64583 9.13889 9.1875 9.08333C9.72917 9.02778 10.2465 8.94792 10.7396 8.84375C11.2326 8.73958 11.6979 8.61111 12.1354 8.45833C12.5729 8.30556 12.9722 8.13194 13.3333 7.9375V5.4375C12.9722 5.63194 12.5729 5.80556 12.1354 5.95833C11.6979 6.11111 11.2326 6.23958 10.7396 6.34375C10.2465 6.44792 9.72917 6.52778 9.1875 6.58333C8.64583 6.63889 8.08333 6.66667 7.5 6.66667C6.91667 6.66667 6.34722 6.63889 5.79167 6.58333C5.23611 6.52778 4.71181 6.44792 4.21875 6.34375C3.72569 6.23958 3.26389 6.11111 2.83333 5.95833C2.40278 5.80556 2.01389 5.63194 1.66667 5.4375V7.9375C2.01389 8.13194 2.40278 8.30556 2.83333 8.45833C3.26389 8.61111 3.72569 8.73958 4.21875 8.84375C4.71181 8.94792 5.23611 9.02778 5.79167 9.08333C6.34722 9.13889 6.91667 9.16667 7.5 9.16667V9.16667M7.5 13.3333C8.13889 13.3333 8.78819 13.2847 9.44792 13.1875C10.1076 13.0903 10.7153 12.9618 11.2708 12.8021C11.8264 12.6424 12.2917 12.4618 12.6667 12.2604C13.0417 12.059 13.2639 11.8542 13.3333 11.6458V9.60417C12.9722 9.79861 12.5729 9.97222 12.1354 10.125C11.6979 10.2778 11.2326 10.4062 10.7396 10.5104C10.2465 10.6146 9.72917 10.6944 9.1875 10.75C8.64583 10.8056 8.08333 10.8333 7.5 10.8333C6.91667 10.8333 6.34722 10.8056 5.79167 10.75C5.23611 10.6944 4.71181 10.6146 4.21875 10.5104C3.72569 10.4062 3.26389 10.2778 2.83333 10.125C2.40278 9.97222 2.01389 9.79861 1.66667 9.60417V11.6667C1.73611 11.875 1.95486 12.0764 2.32292 12.2708C2.69097 12.4653 3.15278 12.6424 3.70833 12.8021C4.26389 12.9618 4.875 13.0903 5.54167 13.1875C6.20833 13.2847 6.86111 13.3333 7.5 13.3333V13.3333"/></svg>
            <span>Master Data</span>
            <svg class="icon nav__chevron" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" aria-hidden="true" focusable="false"><path d="M4 6L8 10L12 6" stroke-width="2" stroke-linecap="round"/></svg>
          </summary>
          <div class="nav__sub">
            <a class="nav__link is-active" aria-current="page" href="{{ route('manajemen_admin') }}"><svg class="icon" width="17" height="17" viewBox="0 0 17 17" fill="currentColor" aria-hidden="true" focusable="false"><path d="M1.66667 16.6667C1.20833 16.6667 0.815972 16.5035 0.489583 16.1771C0.163194 15.8507 0 15.4583 0 15V5.83333C0 5.375 0.163194 4.98264 0.489583 4.65625C0.815972 4.32986 1.20833 4.16667 1.66667 4.16667H5.83333V1.66667C5.83333 1.20833 5.99653 0.815972 6.32292 0.489583C6.64931 0.163194 7.04167 0 7.5 0H9.16667C9.625 0 10.0174 0.163194 10.3438 0.489583C10.6701 0.815972 10.8333 1.20833 10.8333 1.66667V4.16667H15C15.4583 4.16667 15.8507 4.32986 16.1771 4.65625C16.5035 4.98264 16.6667 5.375 16.6667 5.83333V15C16.6667 15.4583 16.5035 15.8507 16.1771 16.1771C15.8507 16.5035 15.4583 16.6667 15 16.6667H1.66667ZM1.66667 15H15V5.83333H10.8333C10.8333 6.29167 10.6701 6.68403 10.3438 7.01042C10.0174 7.33681 9.625 7.5 9.16667 7.5H7.5C7.04167 7.5 6.64931 7.33681 6.32292 7.01042C5.99653 6.68403 5.83333 6.29167 5.83333 5.83333H1.66667V15ZM3.33333 13.3333H8.33333V12.9583C8.33333 12.7222 8.26736 12.5035 8.13542 12.3021C8.00347 12.1007 7.81944 11.9444 7.58333 11.8333C7.30556 11.7083 7.02431 11.6146 6.73958 11.5521C6.45486 11.4896 6.15278 11.4583 5.83333 11.4583C5.51389 11.4583 5.21181 11.4896 4.92708 11.5521C4.64236 11.6146 4.36111 11.7083 4.08333 11.8333C3.84722 11.9444 3.66319 12.1007 3.53125 12.3021C3.39931 12.5035 3.33333 12.7222 3.33333 12.9583V13.3333ZM10 12.0833H13.3333V10.8333H10V12.0833ZM5.83333 10.8333C6.18056 10.8333 6.47569 10.7118 6.71875 10.4688C6.96181 10.2257 7.08333 9.93056 7.08333 9.58333C7.08333 9.23611 6.96181 8.94097 6.71875 8.69792C6.47569 8.45486 6.18056 8.33333 5.83333 8.33333C5.48611 8.33333 5.19097 8.45486 4.94792 8.69792C4.70486 8.94097 4.58333 9.23611 4.58333 9.58333C4.58333 9.93056 4.70486 10.2257 4.94792 10.4688C5.19097 10.7118 5.48611 10.8333 5.83333 10.8333ZM10 9.58333H13.3333V8.33333H10V9.58333ZM7.5 5.83333H9.16667V1.66667H7.5V5.83333Z" fill="white"/></svg><span>Admin UKM</span></a>
            <a class="nav__link" href="{{ route('manajemen_user') }}"><svg class="icon" width="22" height="16" viewBox="0 0 22 16" fill="currentColor" aria-hidden="true" focusable="false"><path d="M0 16V13.2C0 12.6333 0.145833 12.1125 0.4375 11.6375C0.729167 11.1625 1.11667 10.8 1.6 10.55C2.63333 10.0333 3.68333 9.64583 4.75 9.3875C5.81667 9.12917 6.9 9 8 9C9.1 9 10.1833 9.12917 11.25 9.3875C12.3167 9.64583 13.3667 10.0333 14.4 10.55C14.8833 10.8 15.2708 11.1625 15.5625 11.6375C15.8542 12.1125 16 12.6333 16 13.2V16H0ZM18 16V13C18 12.2667 17.7958 11.5625 17.3875 10.8875C16.9792 10.2125 16.4 9.63333 15.65 9.15C16.5 9.25 17.3 9.42083 18.05 9.6625C18.8 9.90417 19.5 10.2 20.15 10.55C20.75 10.8833 21.2083 11.2542 21.525 11.6625C21.8417 12.0708 22 12.5167 22 13V16H18ZM8 8C6.9 8 5.95833 7.60833 5.175 6.825C4.39167 6.04167 4 5.1 4 4C4 2.9 4.39167 1.95833 5.175 1.175C5.95833 0.391667 6.9 0 8 0C9.1 0 10.0417 0.391667 10.825 1.175C11.6083 1.95833 12 2.9 12 4C12 5.1 11.6083 6.04167 10.825 6.825C10.0417 7.60833 9.1 8 8 8ZM18 4C18 5.1 17.6083 6.04167 16.825 6.825C16.0417 7.60833 15.1 8 14 8C13.8167 8 13.5833 7.97917 13.3 7.9375C13.0167 7.89583 12.7833 7.85 12.6 7.8C13.05 7.26667 13.3958 6.675 13.6375 6.025C13.8792 5.375 14 4.7 14 4C14 3.3 13.8792 2.625 13.6375 1.975C13.3958 1.325 13.05 0.733333 12.6 0.2C12.8333 0.116667 13.0667 0.0625 13.3 0.0375C13.5333 0.0125 13.7667 0 14 0C15.1 0 16.0417 0.391667 16.825 1.175C17.6083 1.95833 18 2.9 18 4ZM2 14H14V13.2C14 13.0167 13.9542 12.85 13.8625 12.7C13.7708 12.55 13.65 12.4333 13.5 12.35C12.6 11.9 11.6917 11.5625 10.775 11.3375C9.85833 11.1125 8.93333 11 8 11C7.06667 11 6.14167 11.1125 5.225 11.3375C4.30833 11.5625 3.4 11.9 2.5 12.35C2.35 12.4333 2.22917 12.55 2.1375 12.7C2.04583 12.85 2 13.0167 2 13.2V14ZM8 6C8.55 6 9.02083 5.80417 9.4125 5.4125C9.80417 5.02083 10 4.55 10 4C10 3.45 9.80417 2.97917 9.4125 2.5875C9.02083 2.19583 8.55 2 8 2C7.45 2 6.97917 2.19583 6.5875 2.5875C6.19583 2.97917 6 3.45 6 4C6 4.55 6.19583 5.02083 6.5875 5.4125C6.97917 5.80417 7.45 6 8 6Z"/></svg><span>User Mahasiswa</span></a>
            <a class="nav__link" href="{{ route('ukm_masterdata') }}"><svg class="icon" width="19" height="17" viewBox="0 0 19 17" fill="currentColor" aria-hidden="true" focusable="false"><path d="M0 16.5V0H9.16667V3.66667H18.3333V16.5H0ZM1.83333 14.6667H7.33333V12.8333H1.83333V14.6667ZM1.83333 11H7.33333V9.16667H1.83333V11ZM1.83333 7.33333H7.33333V5.5H1.83333V7.33333ZM1.83333 3.66667H7.33333V1.83333H1.83333V3.66667ZM9.16667 14.6667H16.5V5.5H9.16667V14.6667ZM11 9.16667V7.33333H14.6667V9.16667H11ZM11 12.8333V11H14.6667V12.8333H11Z"/></svg><span>UKM</span></a>
            <a class="nav__link" href="{{ route('kategori') }}"><svg class="icon" width="19" height="15" viewBox="0 0 19 15" fill="currentColor" aria-hidden="true" focusable="false"><path d="M0 14.6667V12.8333H9.16667V14.6667H0ZM2.75 11.9167C2.24583 11.9167 1.81424 11.7372 1.45521 11.3781C1.09618 11.0191 0.916667 10.5875 0.916667 10.0833V1.83333C0.916667 1.32917 1.09618 0.897569 1.45521 0.538542C1.81424 0.179514 2.24583 0 2.75 0H15.5833C16.0875 0 16.5191 0.179514 16.8781 0.538542C17.2372 0.897569 17.4167 1.32917 17.4167 1.83333H2.75V10.0833H9.16667V11.9167H2.75ZM16.5 12.8333V5.5H12.8333V12.8333H16.5ZM12.375 14.6667C11.9931 14.6667 11.6684 14.533 11.401 14.2656C11.1337 13.9983 11 13.6736 11 13.2917V5.04167C11 4.65972 11.1337 4.33507 11.401 4.06771C11.6684 3.80035 11.9931 3.66667 12.375 3.66667H16.9583C17.3403 3.66667 17.6649 3.80035 17.9323 4.06771C18.1997 4.33507 18.3333 4.65972 18.3333 5.04167V13.2917C18.3333 13.6736 18.1997 13.9983 17.9323 14.2656C17.6649 14.533 17.3403 14.6667 16.9583 14.6667H12.375ZM14.6667 7.79167C14.8653 7.79167 15.0295 7.72292 15.1594 7.58542C15.2892 7.44792 15.3542 7.2875 15.3542 7.10417C15.3542 6.90556 15.2892 6.74132 15.1594 6.61146C15.0295 6.4816 14.8653 6.41667 14.6667 6.41667C14.4833 6.41667 14.3229 6.4816 14.1854 6.61146C14.0479 6.74132 13.9792 6.90556 13.9792 7.10417C13.9792 7.2875 14.0479 7.44792 14.1854 7.58542C14.3229 7.72292 14.4833 7.79167 14.6667 7.79167Z"/></svg><span>Kategori</span></a>
          </div>
        </details>
        <a class="nav__link" href="{{ route('riwayat_peminjaman') }}"><svg class="icon" width="15" height="15" viewBox="0 0 15 15" fill="currentColor" aria-hidden="true" focusable="false"><path d="M7.5 15C5.58333 15 3.91319 14.3646 2.48958 13.0938C1.06597 11.8229 0.25 10.2361 0.0416667 8.33333H1.75C1.94444 9.77778 2.58681 10.9722 3.67708 11.9167C4.76736 12.8611 6.04167 13.3333 7.5 13.3333C9.125 13.3333 10.5035 12.7674 11.6354 11.6354C12.7674 10.5035 13.3333 9.125 13.3333 7.5C13.3333 5.875 12.7674 4.49653 11.6354 3.36458C10.5035 2.23264 9.125 1.66667 7.5 1.66667C6.54167 1.66667 5.64583 1.88889 4.8125 2.33333C3.97917 2.77778 3.27778 3.38889 2.70833 4.16667H5V5.83333H0V0.833333H1.66667V2.79167C2.375 1.90278 3.23958 1.21528 4.26042 0.729167C5.28125 0.243056 6.36111 0 7.5 0C8.54167 0 9.51736 0.197917 10.4271 0.59375C11.3368 0.989583 12.1285 1.52431 12.8021 2.19792C13.4757 2.87153 14.0104 3.66319 14.4062 4.57292C14.8021 5.48264 15 6.45833 15 7.5C15 8.54167 14.8021 9.51736 14.4062 10.4271C14.0104 11.3368 13.4757 12.1285 12.8021 12.8021C12.1285 13.4757 11.3368 14.0104 10.4271 14.4062C9.51736 14.8021 8.54167 15 7.5 15V15M9.83333 11L6.66667 7.83333V3.33333H8.33333V7.16667L11 9.83333L9.83333 11V11"/></svg><span>Riwayat Peminjaman</span></a>
        <a class="nav__link" href="{{ route('pengaturan_admin_apk') }}"><svg class="icon" width="15" height="15" viewBox="0 0 15 15" fill="currentColor" aria-hidden="true" focusable="false"><path d="M12.9635 5.23695L13.3 6.34631L15 6.00816V8.99184L13.3 8.65369L12.9635 9.76305V9.76305L12.417 10.7854L13.8582 11.7484L11.7484 13.8582L10.7854 12.417L9.76305 12.9635V12.9635L8.65369 13.3L8.99184 15H6.00816L6.34631 13.3L5.23695 12.9635V12.9635L4.21456 12.417L3.25159 13.8582L1.14181 11.7484L2.583 10.7854L2.03652 9.76305V9.76305L1.7 8.65369L0 8.99184V6.00816L1.7 6.34631L2.03652 5.23695V5.23695L2.583 4.21456L1.14181 3.25159L3.25159 1.14181L4.21456 2.583L5.23695 2.03652V2.03652L6.34631 1.7L6.00816 0L8.99184 0L8.65369 1.7L9.76305 2.03652V2.03652L10.7854 2.583L11.7484 1.14181L13.8582 3.25159L12.417 4.21456L12.9635 5.23695V5.23695ZM11.8802 5.68566L12.15 6.57506L13.85 6.23691V8.76309L12.15 8.42494L11.8802 9.31434V9.31434L11.4421 10.134L12.8833 11.097L11.097 12.8833L10.134 11.4421L9.31434 11.8802V11.8802L8.42494 12.15L8.76309 13.85H6.23691L6.57506 12.15L5.68566 11.8802V11.8802L4.86599 11.4421L3.90301 12.8833L2.11673 11.097L3.55792 10.134L3.1198 9.31434V9.31434L2.85 8.42494L1.15 8.76309V6.23691L2.85 6.57506L3.1198 5.68566V5.68566L3.55792 4.86599L2.11673 3.90301L3.90301 2.11673L4.86599 3.55792L5.68566 3.1198V3.1198L6.57506 2.85L6.23691 1.15H8.76309L8.42494 2.85L9.31434 3.1198V3.1198L10.134 3.55792L11.097 2.11673L12.8833 3.90301L11.4421 4.86599L11.8802 5.68566V5.68566ZM10.3549 7.5C10.3549 6.74285 10.0541 6.0167 9.51869 5.48131C8.9833 4.94592 8.25715 4.64514 7.5 4.64514C6.74285 4.64514 6.0167 4.94592 5.48131 5.48131C4.94592 6.0167 4.64514 6.74285 4.64514 7.5C4.64514 8.25715 4.94592 8.9833 5.48131 9.51869C6.0167 10.0541 6.74285 10.3549 7.5 10.3549C8.25715 10.3549 8.9833 10.0541 9.51869 9.51869C10.0541 8.9833 10.3549 8.25715 10.3549 7.5ZM9.18233 7.5C9.18233 7.05382 9.00508 6.62591 8.68958 6.31042C8.37409 5.99492 7.94618 5.81767 7.5 5.81767C7.05382 5.81767 6.62591 5.99492 6.31042 6.31042C5.99492 6.62591 5.81767 7.05382 5.81767 7.5C5.81767 7.94618 5.99492 8.37409 6.31042 8.68958C6.62591 9.00508 7.05382 9.18233 7.5 9.18233C7.94618 9.18233 8.37409 9.00508 8.68958 8.68958C9.00508 8.37409 9.18233 7.94618 9.18233 7.5Z" fill-rule="evenodd" clip-rule="evenodd"/></svg><span>Pengaturan</span></a>
      </nav>
    </div>

    <div class="sidebar__bottom">
      <div class="account">
        <div class="avatar avatar--initials" aria-hidden="true">RD</div>
        <div class="account__text">
          <div class="account__name">Raffael Deannova</div>
          <div class="account__status"><span class="dot" aria-hidden="true"></span>Aktif</div>
        </div>
        <button type="button" class="account__logout" title="Keluar" aria-label="Keluar"><svg class="icon" width="14" height="14" viewBox="0 0 14 14" fill="currentColor" aria-hidden="true" focusable="false"><path d="M1.5 13.5C1.0875 13.5 0.734375 13.3531 0.440625 13.0594C0.146875 12.7656 0 12.4125 0 12V1.5C0 1.0875 0.146875 0.734375 0.440625 0.440625C0.734375 0.146875 1.0875 0 1.5 0H6.75V1.5H1.5V1.5V1.5V12V12V12H6.75V13.5H1.5V13.5M9.75 10.5L8.71875 9.4125L10.6313 7.5H4.5V6H10.6313L8.71875 4.0875L9.75 3L13.5 6.75L9.75 10.5V10.5"/></svg></button>
      </div>
    </div>
  </aside>
  <div class="backdrop" data-nav-close></div>

  <!-- ================= KONTEN ================= -->
  <div class="content">
    <header class="topbar">
      <button type="button" class="topbar__menu" data-nav-open aria-controls="sidebar" aria-expanded="false" aria-label="Buka menu">
        <svg class="icon" width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M3 5h14M3 10h14M3 15h14"/></svg>
      </button>
      <span class="topbar__title">INVENTA</span>
    </header>

    <main class="main" id="konten">
      <div class="page">

        <header class="page-header">
          <div>
            <h1 class="page-title">Manajemen Akun Admin UKM</h1>
            <p class="page-subtitle">Kelola akses dan status akun Admin UKM.</p>
          </div>
          <a href="{{ route('create_adminukm') }}"><button type="button" class="btn btn--primary"><svg class="icon" width="17" height="12" viewBox="0 0 17 12" fill="currentColor" aria-hidden="true" focusable="false"><path d="M12.75 7.5V5.25H10.5V3.75H12.75V1.5H14.25V3.75H16.5V5.25H14.25V7.5H12.75V7.5M6 6C5.175 6 4.46875 5.70625 3.88125 5.11875C3.29375 4.53125 3 3.825 3 3C3 2.175 3.29375 1.46875 3.88125 0.88125C4.46875 0.29375 5.175 0 6 0C6.825 0 7.53125 0.29375 8.11875 0.88125C8.70625 1.46875 9 2.175 9 3C9 3.825 8.70625 4.53125 8.11875 5.11875C7.53125 5.70625 6.825 6 6 6V6M0 12V9.9C0 9.475 0.109375 9.08437 0.328125 8.72812C0.546875 8.37187 0.8375 8.1 1.2 7.9125C1.975 7.525 2.7625 7.23438 3.5625 7.04063C4.3625 6.84688 5.175 6.75 6 6.75C6.825 6.75 7.6375 6.84688 8.4375 7.04063C9.2375 7.23438 10.025 7.525 10.8 7.9125C11.1625 8.1 11.4531 8.37187 11.6719 8.72812C11.8906 9.08437 12 9.475 12 9.9V12H0V12M1.5 10.5H10.5V9.9C10.5 9.7625 10.4656 9.6375 10.3969 9.525C10.3281 9.4125 10.2375 9.325 10.125 9.2625C9.45 8.925 8.76875 8.67188 8.08125 8.50313C7.39375 8.33438 6.7 8.25 6 8.25C5.3 8.25 4.60625 8.33438 3.91875 8.50313C3.23125 8.67188 2.55 8.925 1.875 9.2625C1.7625 9.325 1.67188 9.4125 1.60312 9.525C1.53437 9.6375 1.5 9.7625 1.5 9.9V10.5V10.5M6 4.5C6.4125 4.5 6.76562 4.35312 7.05937 4.05937C7.35312 3.76562 7.5 3.4125 7.5 3C7.5 2.5875 7.35312 2.23438 7.05937 1.94062C6.76562 1.64687 6.4125 1.5 6 1.5C5.5875 1.5 5.23438 1.64687 4.94063 1.94062C4.64688 2.23438 4.5 2.5875 4.5 3C4.5 3.4125 4.64688 3.76562 4.94063 4.05937C5.23438 4.35312 5.5875 4.5 6 4.5V4.5M6 3V3V3V3V3V3V3V3V3V3M6 10.5V10.5V10.5V10.5V10.5V10.5V10.5V10.5V10.5V10.5V10.5V10.5V10.5" fill="white"/></svg><span>Tambah Admin UKM</span></button></a>
        </header>

        <section class="stats" aria-label="Ringkasan akun">
      <div class="stat">
        <div>
          <p class="stat__label">Total Akun Admin</p>
          <p class="stat__value">34</p>
        </div>
        <div class="stat__icon stat__icon--total"><svg class="icon" width="22" height="16" viewBox="0 0 22 16" fill="currentColor" aria-hidden="true" focusable="false"><path d="M0 16V13.2C0 12.6333 0.145833 12.1125 0.4375 11.6375C0.729167 11.1625 1.11667 10.8 1.6 10.55C2.63333 10.0333 3.68333 9.64583 4.75 9.3875C5.81667 9.12917 6.9 9 8 9C9.1 9 10.1833 9.12917 11.25 9.3875C12.3167 9.64583 13.3667 10.0333 14.4 10.55C14.8833 10.8 15.2708 11.1625 15.5625 11.6375C15.8542 12.1125 16 12.6333 16 13.2V16H0V16M18 16V13C18 12.2667 17.7958 11.5625 17.3875 10.8875C16.9792 10.2125 16.4 9.63333 15.65 9.15C16.5 9.25 17.3 9.42083 18.05 9.6625C18.8 9.90417 19.5 10.2 20.15 10.55C20.75 10.8833 21.2083 11.2542 21.525 11.6625C21.8417 12.0708 22 12.5167 22 13V16H18V16M8 8C6.9 8 5.95833 7.60833 5.175 6.825C4.39167 6.04167 4 5.1 4 4C4 2.9 4.39167 1.95833 5.175 1.175C5.95833 0.391667 6.9 0 8 0C9.1 0 10.0417 0.391667 10.825 1.175C11.6083 1.95833 12 2.9 12 4C12 5.1 11.6083 6.04167 10.825 6.825C10.0417 7.60833 9.1 8 8 8V8M18 4C18 5.1 17.6083 6.04167 16.825 6.825C16.0417 7.60833 15.1 8 14 8C13.8167 8 13.5833 7.97917 13.3 7.9375C13.0167 7.89583 12.7833 7.85 12.6 7.8C13.05 7.26667 13.3958 6.675 13.6375 6.025C13.8792 5.375 14 4.7 14 4C14 3.3 13.8792 2.625 13.6375 1.975C13.3958 1.325 13.05 0.733333 12.6 0.2C12.8333 0.116667 13.0667 0.0625 13.3 0.0375C13.5333 0.0125 13.7667 0 14 0C15.1 0 16.0417 0.391667 16.825 1.175C17.6083 1.95833 18 2.9 18 4V4M2 14H14V13.2C14 13.0167 13.9542 12.85 13.8625 12.7C13.7708 12.55 13.65 12.4333 13.5 12.35C12.6 11.9 11.6917 11.5625 10.775 11.3375C9.85833 11.1125 8.93333 11 8 11C7.06667 11 6.14167 11.1125 5.225 11.3375C4.30833 11.5625 3.4 11.9 2.5 12.35C2.35 12.4333 2.22917 12.55 2.1375 12.7C2.04583 12.85 2 13.0167 2 13.2V14V14M8 6C8.55 6 9.02083 5.80417 9.4125 5.4125C9.80417 5.02083 10 4.55 10 4C10 3.45 9.80417 2.97917 9.4125 2.5875C9.02083 2.19583 8.55 2 8 2C7.45 2 6.97917 2.19583 6.5875 2.5875C6.19583 2.97917 6 3.45 6 4C6 4.55 6.19583 5.02083 6.5875 5.4125C6.97917 5.80417 7.45 6 8 6V6M8 14V14V14V14V14V14V14V14V14V14V14V14V14M8 4V4V4V4V4V4V4V4V4V4"/></svg></div>
      </div>
      <div class="stat">
        <div>
          <p class="stat__label">Akun Aktif</p>
          <p class="stat__value">29</p>
        </div>
        <div class="stat__icon stat__icon--active"><svg class="icon" width="22" height="21" viewBox="0 0 22 21" fill="currentColor" aria-hidden="true" focusable="false"><path d="M7.6 21L5.7 17.8L2.1 17L2.45 13.3L0 10.5L2.45 7.7L2.1 4L5.7 3.2L7.6 0L11 1.45L14.4 0L16.3 3.2L19.9 4L19.55 7.7L22 10.5L19.55 13.3L19.9 17L16.3 17.8L14.4 21L11 19.55L7.6 21V21M9.95 14.05L15.6 8.4L14.2 6.95L9.95 11.2L7.8 9.1L6.4 10.5L9.95 14.05V14.05"/></svg></div>
      </div>
      <div class="stat">
        <div>
          <p class="stat__label">Akun Dinonaktifkan</p>
          <p class="stat__value">1</p>
        </div>
        <div class="stat__icon stat__icon--inactive"><svg class="icon" width="20" height="20" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" focusable="false"><path d="M18.4 19.825L15.775 17.2H2.625V14.4C2.625 13.8333 2.77083 13.3125 3.0625 12.8375C3.35417 12.3625 3.74167 12 4.225 11.75C4.975 11.3667 5.7375 11.0583 6.5125 10.825C7.2875 10.5917 8.075 10.4167 8.875 10.3V10.3V10.3L0 1.425L1.425 0L19.825 18.4L18.4 19.825V19.825M4.625 15.2H13.775L10.775 12.2C10.7417 12.2 10.7167 12.2 10.7 12.2C10.6833 12.2 10.6583 12.2 10.625 12.2C9.69167 12.2 8.76667 12.3125 7.85 12.5375C6.93333 12.7625 6.025 13.1 5.125 13.55C4.975 13.6333 4.85417 13.75 4.7625 13.9C4.67083 14.05 4.625 14.2167 4.625 14.4V15.2V15.2M17.025 11.75C17.5083 11.9833 17.8917 12.3375 18.175 12.8125C18.4583 13.2875 18.6083 13.8 18.625 14.35V14.35L15.275 11C15.575 11.1167 15.8708 11.2333 16.1625 11.35C16.4542 11.4667 16.7417 11.6 17.025 11.75V11.75M12.825 8.55L11.35 7.075C11.7333 6.925 12.0417 6.67917 12.275 6.3375C12.5083 5.99583 12.625 5.61667 12.625 5.2C12.625 4.65 12.4292 4.17917 12.0375 3.7875C11.6458 3.39583 11.175 3.2 10.625 3.2C10.2083 3.2 9.82917 3.31667 9.4875 3.55C9.14583 3.78333 8.9 4.09167 8.75 4.475L7.275 3C7.65833 2.43333 8.14167 1.99167 8.725 1.675C9.30833 1.35833 9.94167 1.2 10.625 1.2C11.725 1.2 12.6667 1.59167 13.45 2.375C14.2333 3.15833 14.625 4.1 14.625 5.2C14.625 5.88333 14.4667 6.51667 14.15 7.1C13.8333 7.68333 13.3917 8.16667 12.825 8.55V8.55M13.775 15.2H4.625V15.2C4.625 15.2 4.67083 15.2 4.7625 15.2C4.85417 15.2 4.975 15.2 5.125 15.2C5.575 15.2 6.04167 15.2 6.525 15.2C7.00833 15.2 7.57917 15.2 8.2375 15.2C8.89583 15.2 9.67083 15.2 10.5625 15.2C11.4542 15.2 12.525 15.2 13.775 15.2V15.2V15.2V15.2V15.2M10.05 5.775V5.775V5.775V5.775V5.775V5.775V5.775V5.775V5.775"/></svg></div>
      </div>
        </section>

        <section class="toolbar" aria-label="Pencarian dan filter">
          <div class="search">
            <svg class="icon search__icon" width="14" height="18" viewBox="0 0 14 18" fill="currentColor" aria-hidden="true" focusable="false"><path d="M12.45 13.5L7.725 8.775C7.35 9.075 6.91875 9.3125 6.43125 9.4875C5.94375 9.6625 5.425 9.75 4.875 9.75C3.5125 9.75 2.35938 9.27813 1.41562 8.33438C0.471875 7.39063 0 6.2375 0 4.875C0 3.5125 0.471875 2.35938 1.41562 1.41562C2.35938 0.471875 3.5125 0 4.875 0C6.2375 0 7.39063 0.471875 8.33438 1.41562C9.27813 2.35938 9.75 3.5125 9.75 4.875C9.75 5.425 9.6625 5.94375 9.4875 6.43125C9.3125 6.91875 9.075 7.35 8.775 7.725L13.5 12.45L12.45 13.5V13.5M4.875 8.25C5.8125 8.25 6.60938 7.92188 7.26562 7.26562C7.92188 6.60938 8.25 5.8125 8.25 4.875C8.25 3.9375 7.92188 3.14062 7.26562 2.48438C6.60938 1.82812 5.8125 1.5 4.875 1.5C3.9375 1.5 3.14062 1.82812 2.48438 2.48438C1.82812 3.14062 1.5 3.9375 1.5 4.875C1.5 5.8125 1.82812 6.60938 2.48438 7.26562C3.14062 7.92188 3.9375 8.25 4.875 8.25V8.25"/></svg>
            <input class="search__input" type="search" placeholder="Cari Nama Admin, NIM, atau UKM..." aria-label="Cari admin">
          </div>
          <div class="filters">
            <select class="select" aria-label="Filter UKM">
              <option>Filter UKM (Semua)</option>
              <option>Fotografi</option>
              <option>Olahraga</option>
              <option>Seni</option>
              <option>Robotika</option>
              <option>Musik</option>
            </select>
            <select class="select" aria-label="Filter status">
              <option>Filter Status (Semua Status)</option>
              <option>Aktif</option>
              <option>Nonaktif</option>
            </select>
            <select class="select" aria-label="Urutkan">
              <option>Urutkan: Terkini</option>
              <option>Urutkan: Terlama</option>
              <option>Urutkan: Nama A-Z</option>
            </select>
            <button type="button" class="btn-reset" aria-label="Atur ulang filter"><svg class="icon" width="12" height="12" viewBox="0 0 12 12" fill="currentColor" aria-hidden="true" focusable="false"><path d="M6 12C4.325 12 2.90625 11.4188 1.74375 10.2563C0.58125 9.09375 0 7.675 0 6C0 4.325 0.58125 2.90625 1.74375 1.74375C2.90625 0.58125 4.325 0 6 0C6.8625 0 7.6875 0.178125 8.475 0.534375C9.2625 0.890625 9.9375 1.4 10.5 2.0625V0H12V5.25H6.75V3.75H9.9C9.5 3.05 8.95312 2.5 8.25937 2.1C7.56562 1.7 6.8125 1.5 6 1.5C4.75 1.5 3.6875 1.9375 2.8125 2.8125C1.9375 3.6875 1.5 4.75 1.5 6C1.5 7.25 1.9375 8.3125 2.8125 9.1875C3.6875 10.0625 4.75 10.5 6 10.5C6.9625 10.5 7.83125 10.225 8.60625 9.675C9.38125 9.125 9.925 8.4 10.2375 7.5H11.8125C11.4625 8.825 10.75 9.90625 9.675 10.7437C8.6 11.5812 7.375 12 6 12V12"/></svg><span class="btn-reset__label">Atur ulang</span></button>
          </div>
        </section>

        <section class="table-card" aria-label="Daftar akun admin UKM">
          <div class="table-wrap">
            <table class="table">
              <thead>
                <tr>
                  <th scope="col">UKM</th>
                  <th scope="col">Nama Admin &amp; NIM</th>
                  <th scope="col">Kontak / Email</th>
                  <th scope="col" class="col-created">Tanggal dibuat</th>
                  <th scope="col" class="col-login">Terakhir login</th>
                  <th scope="col">Status</th>
                  <th scope="col"><center>Aksi</center></th>
                </tr>
              </thead>
              <tbody>
          <tr>
            <td class="cell-ukm" data-label="UKM"><span class="chip">Fotografi</span></td>
            <td class="cell-admin" data-label="Nama Admin &amp; NIM">
              <div class="user">
                <img class="avatar" src="images/foto_profil/profil1.png" alt="" width="36" height="36" loading="lazy">
                <div class="user__text">
                  <div class="user__name">Achmad Hanafi</div>
                  <div class="user__nim">NIM: 2105346081</div>
                </div>
              </div>
            </td>
            <td class="cell-contact" data-label="Kontak / Email">
              <div class="contact__email">achmad.h@polines.ac.id</div>
              <div class="contact__phone">+62 812-4455-8901</div>
            </td>
            <td class="col-created" data-label="Tanggal dibuat"><span class="date">24 April 2024</span></td>
            <td class="col-login" data-label="Terakhir login"><span class="date">24 April 2024</span></td>
            <td class="cell-status" data-label="Status">
              <label class="switch">
                <input type="checkbox" role="switch" aria-label="Status akun Achmad Hanafi" checked>
                <span class="switch__track" aria-hidden="true"></span>
              </label>
            </td>
            <td class="cell-actions" data-label="Aksi">
              <div class="actions">
              <button type="button" class="icon-btn" title="Edit" aria-label="Edit Achmad Hanafi"><svg class="icon" width="14" height="14" viewBox="0 0 14 14" fill="currentColor" aria-hidden="true" focusable="false"><path d="M1.5 12H2.56875L9.9 4.66875L8.83125 3.6L1.5 10.9312V12V12M0 13.5V10.3125L9.9 0.43125C10.05 0.29375 10.2156 0.1875 10.3969 0.1125C10.5781 0.0375 10.7688 0 10.9688 0C11.1687 0 11.3625 0.0375 11.55 0.1125C11.7375 0.1875 11.9 0.3 12.0375 0.45L13.0688 1.5C13.2188 1.6375 13.3281 1.8 13.3969 1.9875C13.4656 2.175 13.5 2.3625 13.5 2.55C13.5 2.75 13.4656 2.94062 13.3969 3.12188C13.3281 3.30313 13.2188 3.46875 13.0688 3.61875L3.1875 13.5H0V13.5M12 2.55V2.55L10.95 1.5V1.5L12 2.55V2.55M9.35625 4.14375L8.83125 3.6V3.6L9.9 4.66875V4.66875L9.35625 4.14375V4.14375"/></svg></button>
              <button type="button" class="icon-btn" title="Reset kata sandi" aria-label="Reset kata sandi Achmad Hanafi"><svg class="icon" width="18" height="9" viewBox="0 0 18 9" fill="currentColor" aria-hidden="true" focusable="false"><path d="M4.5 6C4.0875 6 3.73438 5.85312 3.44062 5.55937C3.14687 5.26562 3 4.9125 3 4.5C3 4.0875 3.14687 3.73438 3.44062 3.44062C3.73438 3.14687 4.0875 3 4.5 3C4.9125 3 5.26562 3.14687 5.55937 3.44062C5.85312 3.73438 6 4.0875 6 4.5C6 4.9125 5.85312 5.26562 5.55937 5.55937C5.26562 5.85312 4.9125 6 4.5 6V6M4.5 9C3.25 9 2.1875 8.5625 1.3125 7.6875C0.4375 6.8125 0 5.75 0 4.5C0 3.25 0.4375 2.1875 1.3125 1.3125C2.1875 0.4375 3.25 0 4.5 0C5.3375 0 6.09687 0.20625 6.77812 0.61875C7.45937 1.03125 8 1.575 8.4 2.25H15L17.25 4.5L13.875 7.875L12.375 6.75L10.875 7.875L9.28125 6.75H8.4C8 7.425 7.45937 7.96875 6.77812 8.38125C6.09687 8.79375 5.3375 9 4.5 9V9M4.5 7.5C5.2 7.5 5.81563 7.2875 6.34688 6.8625C6.87813 6.4375 7.23125 5.9 7.40625 5.25H9.75L10.8375 6.01875L12.375 4.875L13.7063 5.90625L15.1125 4.5L14.3625 3.75H7.40625C7.23125 3.1 6.87813 2.5625 6.34688 2.1375C5.81563 1.7125 5.2 1.5 4.5 1.5C3.675 1.5 2.96875 1.79375 2.38125 2.38125C1.79375 2.96875 1.5 3.675 1.5 4.5C1.5 5.325 1.79375 6.03125 2.38125 6.61875C2.96875 7.20625 3.675 7.5 4.5 7.5V7.5"/></svg></button>
              <button type="button" class="icon-btn icon-btn--danger" title="Hapus" aria-label="Hapus Achmad Hanafi"><svg class="icon" width="12" height="14" viewBox="0 0 12 14" fill="currentColor" aria-hidden="true" focusable="false"><path d="M2.25 13.5C1.8375 13.5 1.48438 13.3531 1.19062 13.0594C0.896875 12.7656 0.75 12.4125 0.75 12V2.25H0V0.75H3.75V0H8.25V0.75H12V2.25H11.25V12C11.25 12.4125 11.1031 12.7656 10.8094 13.0594C10.5156 13.3531 10.1625 13.5 9.75 13.5H2.25V13.5M9.75 2.25H2.25V12V12V12H9.75V12V12V2.25V2.25M3.75 10.5H5.25V3.75H3.75V10.5V10.5M6.75 10.5H8.25V3.75H6.75V10.5V10.5M2.25 2.25V2.25V12V12V12V12V12V12V2.25V2.25"/></svg></button>
              </div>
            </td>
          </tr>
          <tr>
            <td class="cell-ukm" data-label="UKM"><span class="chip">Olahraga</span></td>
            <td class="cell-admin" data-label="Nama Admin &amp; NIM">
              <div class="user">
                <img class="avatar" src="images/foto_profil/profil1.png" alt="" width="36" height="36" loading="lazy">
                <div class="user__text">
                  <div class="user__name">Haqqi Raya</div>
                  <div class="user__nim">NIM: 2105346081</div>
                </div>
              </div>
            </td>
            <td class="cell-contact" data-label="Kontak / Email">
              <div class="contact__email">haqqi.raya@polines.ac.id</div>
              <div class="contact__phone">+62 812-4455-8901</div>
            </td>
            <td class="col-created" data-label="Tanggal dibuat"><span class="date">24 April 2024</span></td>
            <td class="col-login" data-label="Terakhir login"><span class="date">24 April 2024</span></td>
            <td class="cell-status" data-label="Status">
              <label class="switch">
                <input type="checkbox" role="switch" aria-label="Status akun Haqqi Raya">
                <span class="switch__track" aria-hidden="true"></span>
              </label>
            </td>
            <td class="cell-actions" data-label="Aksi">
              <div class="actions">
              <button type="button" class="icon-btn" title="Edit" aria-label="Edit Haqqi Raya"><svg class="icon" width="14" height="14" viewBox="0 0 14 14" fill="currentColor" aria-hidden="true" focusable="false"><path d="M1.5 12H2.56875L9.9 4.66875L8.83125 3.6L1.5 10.9312V12V12M0 13.5V10.3125L9.9 0.43125C10.05 0.29375 10.2156 0.1875 10.3969 0.1125C10.5781 0.0375 10.7688 0 10.9688 0C11.1687 0 11.3625 0.0375 11.55 0.1125C11.7375 0.1875 11.9 0.3 12.0375 0.45L13.0688 1.5C13.2188 1.6375 13.3281 1.8 13.3969 1.9875C13.4656 2.175 13.5 2.3625 13.5 2.55C13.5 2.75 13.4656 2.94062 13.3969 3.12188C13.3281 3.30313 13.2188 3.46875 13.0688 3.61875L3.1875 13.5H0V13.5M12 2.55V2.55L10.95 1.5V1.5L12 2.55V2.55M9.35625 4.14375L8.83125 3.6V3.6L9.9 4.66875V4.66875L9.35625 4.14375V4.14375"/></svg></button>
              <button type="button" class="icon-btn icon-btn--danger" title="Hapus" aria-label="Hapus Haqqi Raya"><svg class="icon" width="12" height="14" viewBox="0 0 12 14" fill="currentColor" aria-hidden="true" focusable="false"><path d="M2.25 13.5C1.8375 13.5 1.48438 13.3531 1.19062 13.0594C0.896875 12.7656 0.75 12.4125 0.75 12V2.25H0V0.75H3.75V0H8.25V0.75H12V2.25H11.25V12C11.25 12.4125 11.1031 12.7656 10.8094 13.0594C10.5156 13.3531 10.1625 13.5 9.75 13.5H2.25V13.5M9.75 2.25H2.25V12V12V12H9.75V12V12V2.25V2.25M3.75 10.5H5.25V3.75H3.75V10.5V10.5M6.75 10.5H8.25V3.75H6.75V10.5V10.5M2.25 2.25V2.25V12V12V12V12V12V12V2.25V2.25"/></svg></button>
              </div>
            </td>
          </tr>
          <tr>
            <td class="cell-ukm" data-label="UKM"><span class="chip">Seni</span></td>
            <td class="cell-admin" data-label="Nama Admin &amp; NIM">
              <div class="user">
                <img class="avatar" src="images/foto_profil/profil1.png" alt="" width="36" height="36" loading="lazy">
                <div class="user__text">
                  <div class="user__name">Rafid A. Pratama</div>
                  <div class="user__nim">NIM: 2105346081</div>
                </div>
              </div>
            </td>
            <td class="cell-contact" data-label="Kontak / Email">
              <div class="contact__email">rafid.p@polines.ac.id</div>
              <div class="contact__phone">+62 812-4455-8901</div>
            </td>
            <td class="col-created" data-label="Tanggal dibuat"><span class="date">24 April 2024</span></td>
            <td class="col-login" data-label="Terakhir login"><span class="date">24 April 2024</span></td>
            <td class="cell-status" data-label="Status">
              <label class="switch">
                <input type="checkbox" role="switch" aria-label="Status akun Rafid A. Pratama" checked>
                <span class="switch__track" aria-hidden="true"></span>
              </label>
            </td>
            <td class="cell-actions" data-label="Aksi">
              <div class="actions">
              <button type="button" class="icon-btn" title="Edit" aria-label="Edit Rafid A. Pratama"><svg class="icon" width="14" height="14" viewBox="0 0 14 14" fill="currentColor" aria-hidden="true" focusable="false"><path d="M1.5 12H2.56875L9.9 4.66875L8.83125 3.6L1.5 10.9312V12V12M0 13.5V10.3125L9.9 0.43125C10.05 0.29375 10.2156 0.1875 10.3969 0.1125C10.5781 0.0375 10.7688 0 10.9688 0C11.1687 0 11.3625 0.0375 11.55 0.1125C11.7375 0.1875 11.9 0.3 12.0375 0.45L13.0688 1.5C13.2188 1.6375 13.3281 1.8 13.3969 1.9875C13.4656 2.175 13.5 2.3625 13.5 2.55C13.5 2.75 13.4656 2.94062 13.3969 3.12188C13.3281 3.30313 13.2188 3.46875 13.0688 3.61875L3.1875 13.5H0V13.5M12 2.55V2.55L10.95 1.5V1.5L12 2.55V2.55M9.35625 4.14375L8.83125 3.6V3.6L9.9 4.66875V4.66875L9.35625 4.14375V4.14375"/></svg></button>
              <button type="button" class="icon-btn" title="Reset kata sandi" aria-label="Reset kata sandi Rafid A. Pratama"><svg class="icon" width="18" height="9" viewBox="0 0 18 9" fill="currentColor" aria-hidden="true" focusable="false"><path d="M4.5 6C4.0875 6 3.73438 5.85312 3.44062 5.55937C3.14687 5.26562 3 4.9125 3 4.5C3 4.0875 3.14687 3.73438 3.44062 3.44062C3.73438 3.14687 4.0875 3 4.5 3C4.9125 3 5.26562 3.14687 5.55937 3.44062C5.85312 3.73438 6 4.0875 6 4.5C6 4.9125 5.85312 5.26562 5.55937 5.55937C5.26562 5.85312 4.9125 6 4.5 6V6M4.5 9C3.25 9 2.1875 8.5625 1.3125 7.6875C0.4375 6.8125 0 5.75 0 4.5C0 3.25 0.4375 2.1875 1.3125 1.3125C2.1875 0.4375 3.25 0 4.5 0C5.3375 0 6.09687 0.20625 6.77812 0.61875C7.45937 1.03125 8 1.575 8.4 2.25H15L17.25 4.5L13.875 7.875L12.375 6.75L10.875 7.875L9.28125 6.75H8.4C8 7.425 7.45937 7.96875 6.77812 8.38125C6.09687 8.79375 5.3375 9 4.5 9V9M4.5 7.5C5.2 7.5 5.81563 7.2875 6.34688 6.8625C6.87813 6.4375 7.23125 5.9 7.40625 5.25H9.75L10.8375 6.01875L12.375 4.875L13.7063 5.90625L15.1125 4.5L14.3625 3.75H7.40625C7.23125 3.1 6.87813 2.5625 6.34688 2.1375C5.81563 1.7125 5.2 1.5 4.5 1.5C3.675 1.5 2.96875 1.79375 2.38125 2.38125C1.79375 2.96875 1.5 3.675 1.5 4.5C1.5 5.325 1.79375 6.03125 2.38125 6.61875C2.96875 7.20625 3.675 7.5 4.5 7.5V7.5"/></svg></button>
              <button type="button" class="icon-btn icon-btn--danger" title="Hapus" aria-label="Hapus Rafid A. Pratama"><svg class="icon" width="12" height="14" viewBox="0 0 12 14" fill="currentColor" aria-hidden="true" focusable="false"><path d="M2.25 13.5C1.8375 13.5 1.48438 13.3531 1.19062 13.0594C0.896875 12.7656 0.75 12.4125 0.75 12V2.25H0V0.75H3.75V0H8.25V0.75H12V2.25H11.25V12C11.25 12.4125 11.1031 12.7656 10.8094 13.0594C10.5156 13.3531 10.1625 13.5 9.75 13.5H2.25V13.5M9.75 2.25H2.25V12V12V12H9.75V12V12V2.25V2.25M3.75 10.5H5.25V3.75H3.75V10.5V10.5M6.75 10.5H8.25V3.75H6.75V10.5V10.5M2.25 2.25V2.25V12V12V12V12V12V12V2.25V2.25"/></svg></button>
              </div>
            </td>
          </tr>
          <tr>
            <td class="cell-ukm" data-label="UKM"><span class="chip">Robotika</span></td>
            <td class="cell-admin" data-label="Nama Admin &amp; NIM">
              <div class="user">
                <img class="avatar" src="images/foto_profil/profil1.png" alt="" width="36" height="36" loading="lazy">
                <div class="user__text">
                  <div class="user__name">Raffael Deannova</div>
                  <div class="user__nim">NIM: 2105346081</div>
                </div>
              </div>
            </td>
            <td class="cell-contact" data-label="Kontak / Email">
              <div class="contact__email">raffael.d@polines.ac.id</div>
              <div class="contact__phone">+62 812-4455-8901</div>
            </td>
            <td class="col-created" data-label="Tanggal dibuat"><span class="date">24 April 2024</span></td>
            <td class="col-login" data-label="Terakhir login"><span class="date">24 April 2024</span></td>
            <td class="cell-status" data-label="Status">
              <label class="switch">
                <input type="checkbox" role="switch" aria-label="Status akun Raffael Deannova" checked>
                <span class="switch__track" aria-hidden="true"></span>
              </label>
            </td>
            <td class="cell-actions" data-label="Aksi">
              <div class="actions">
              <button type="button" class="icon-btn" title="Edit" aria-label="Edit Raffael Deannova"><svg class="icon" width="14" height="14" viewBox="0 0 14 14" fill="currentColor" aria-hidden="true" focusable="false"><path d="M1.5 12H2.56875L9.9 4.66875L8.83125 3.6L1.5 10.9312V12V12M0 13.5V10.3125L9.9 0.43125C10.05 0.29375 10.2156 0.1875 10.3969 0.1125C10.5781 0.0375 10.7688 0 10.9688 0C11.1687 0 11.3625 0.0375 11.55 0.1125C11.7375 0.1875 11.9 0.3 12.0375 0.45L13.0688 1.5C13.2188 1.6375 13.3281 1.8 13.3969 1.9875C13.4656 2.175 13.5 2.3625 13.5 2.55C13.5 2.75 13.4656 2.94062 13.3969 3.12188C13.3281 3.30313 13.2188 3.46875 13.0688 3.61875L3.1875 13.5H0V13.5M12 2.55V2.55L10.95 1.5V1.5L12 2.55V2.55M9.35625 4.14375L8.83125 3.6V3.6L9.9 4.66875V4.66875L9.35625 4.14375V4.14375"/></svg></button>
              <button type="button" class="icon-btn" title="Reset kata sandi" aria-label="Reset kata sandi Raffael Deannova"><svg class="icon" width="18" height="9" viewBox="0 0 18 9" fill="currentColor" aria-hidden="true" focusable="false"><path d="M4.5 6C4.0875 6 3.73438 5.85312 3.44062 5.55937C3.14687 5.26562 3 4.9125 3 4.5C3 4.0875 3.14687 3.73438 3.44062 3.44062C3.73438 3.14687 4.0875 3 4.5 3C4.9125 3 5.26562 3.14687 5.55937 3.44062C5.85312 3.73438 6 4.0875 6 4.5C6 4.9125 5.85312 5.26562 5.55937 5.55937C5.26562 5.85312 4.9125 6 4.5 6V6M4.5 9C3.25 9 2.1875 8.5625 1.3125 7.6875C0.4375 6.8125 0 5.75 0 4.5C0 3.25 0.4375 2.1875 1.3125 1.3125C2.1875 0.4375 3.25 0 4.5 0C5.3375 0 6.09687 0.20625 6.77812 0.61875C7.45937 1.03125 8 1.575 8.4 2.25H15L17.25 4.5L13.875 7.875L12.375 6.75L10.875 7.875L9.28125 6.75H8.4C8 7.425 7.45937 7.96875 6.77812 8.38125C6.09687 8.79375 5.3375 9 4.5 9V9M4.5 7.5C5.2 7.5 5.81563 7.2875 6.34688 6.8625C6.87813 6.4375 7.23125 5.9 7.40625 5.25H9.75L10.8375 6.01875L12.375 4.875L13.7063 5.90625L15.1125 4.5L14.3625 3.75H7.40625C7.23125 3.1 6.87813 2.5625 6.34688 2.1375C5.81563 1.7125 5.2 1.5 4.5 1.5C3.675 1.5 2.96875 1.79375 2.38125 2.38125C1.79375 2.96875 1.5 3.675 1.5 4.5C1.5 5.325 1.79375 6.03125 2.38125 6.61875C2.96875 7.20625 3.675 7.5 4.5 7.5V7.5"/></svg></button>
              <button type="button" class="icon-btn icon-btn--danger" title="Hapus" aria-label="Hapus Raffael Deannova"><svg class="icon" width="12" height="14" viewBox="0 0 12 14" fill="currentColor" aria-hidden="true" focusable="false"><path d="M2.25 13.5C1.8375 13.5 1.48438 13.3531 1.19062 13.0594C0.896875 12.7656 0.75 12.4125 0.75 12V2.25H0V0.75H3.75V0H8.25V0.75H12V2.25H11.25V12C11.25 12.4125 11.1031 12.7656 10.8094 13.0594C10.5156 13.3531 10.1625 13.5 9.75 13.5H2.25V13.5M9.75 2.25H2.25V12V12V12H9.75V12V12V2.25V2.25M3.75 10.5H5.25V3.75H3.75V10.5V10.5M6.75 10.5H8.25V3.75H6.75V10.5V10.5M2.25 2.25V2.25V12V12V12V12V12V12V2.25V2.25"/></svg></button>
              </div>
            </td>
          </tr>
          <tr>
            <td class="cell-ukm" data-label="UKM"><span class="chip">Musik</span></td>
            <td class="cell-admin" data-label="Nama Admin &amp; NIM">
              <div class="user">
                <span class="avatar avatar--initials" aria-hidden="true">DW</span>
                <div class="user__text">
                  <div class="user__name">Dimas Wicaksono</div>
                  <div class="user__nim">NIM: 2105346081</div>
                </div>
              </div>
            </td>
            <td class="cell-contact" data-label="Kontak / Email">
              <div class="contact__email">dimas.w@polines.ac.id</div>
              <div class="contact__phone">+62 812-4455-8901</div>
            </td>
            <td class="col-created" data-label="Tanggal dibuat"><span class="date">24 April 2024</span></td>
            <td class="col-login" data-label="Terakhir login"><span class="date">24 April 2024</span></td>
            <td class="cell-status" data-label="Status">
              <label class="switch">
                <input type="checkbox" role="switch" aria-label="Status akun Dimas Wicaksono" checked>
                <span class="switch__track" aria-hidden="true"></span>
              </label>
            </td>
            <td class="cell-actions" data-label="Aksi">
              <div class="actions">
              <button type="button" class="icon-btn" title="Edit" aria-label="Edit Dimas Wicaksono"><svg class="icon" width="14" height="14" viewBox="0 0 14 14" fill="currentColor" aria-hidden="true" focusable="false"><path d="M1.5 12H2.56875L9.9 4.66875L8.83125 3.6L1.5 10.9312V12V12M0 13.5V10.3125L9.9 0.43125C10.05 0.29375 10.2156 0.1875 10.3969 0.1125C10.5781 0.0375 10.7688 0 10.9688 0C11.1687 0 11.3625 0.0375 11.55 0.1125C11.7375 0.1875 11.9 0.3 12.0375 0.45L13.0688 1.5C13.2188 1.6375 13.3281 1.8 13.3969 1.9875C13.4656 2.175 13.5 2.3625 13.5 2.55C13.5 2.75 13.4656 2.94062 13.3969 3.12188C13.3281 3.30313 13.2188 3.46875 13.0688 3.61875L3.1875 13.5H0V13.5M12 2.55V2.55L10.95 1.5V1.5L12 2.55V2.55M9.35625 4.14375L8.83125 3.6V3.6L9.9 4.66875V4.66875L9.35625 4.14375V4.14375"/></svg></button>
              <button type="button" class="icon-btn" title="Reset kata sandi" aria-label="Reset kata sandi Dimas Wicaksono"><svg class="icon" width="18" height="9" viewBox="0 0 18 9" fill="currentColor" aria-hidden="true" focusable="false"><path d="M4.5 6C4.0875 6 3.73438 5.85312 3.44062 5.55937C3.14687 5.26562 3 4.9125 3 4.5C3 4.0875 3.14687 3.73438 3.44062 3.44062C3.73438 3.14687 4.0875 3 4.5 3C4.9125 3 5.26562 3.14687 5.55937 3.44062C5.85312 3.73438 6 4.0875 6 4.5C6 4.9125 5.85312 5.26562 5.55937 5.55937C5.26562 5.85312 4.9125 6 4.5 6V6M4.5 9C3.25 9 2.1875 8.5625 1.3125 7.6875C0.4375 6.8125 0 5.75 0 4.5C0 3.25 0.4375 2.1875 1.3125 1.3125C2.1875 0.4375 3.25 0 4.5 0C5.3375 0 6.09687 0.20625 6.77812 0.61875C7.45937 1.03125 8 1.575 8.4 2.25H15L17.25 4.5L13.875 7.875L12.375 6.75L10.875 7.875L9.28125 6.75H8.4C8 7.425 7.45937 7.96875 6.77812 8.38125C6.09687 8.79375 5.3375 9 4.5 9V9M4.5 7.5C5.2 7.5 5.81563 7.2875 6.34688 6.8625C6.87813 6.4375 7.23125 5.9 7.40625 5.25H9.75L10.8375 6.01875L12.375 4.875L13.7063 5.90625L15.1125 4.5L14.3625 3.75H7.40625C7.23125 3.1 6.87813 2.5625 6.34688 2.1375C5.81563 1.7125 5.2 1.5 4.5 1.5C3.675 1.5 2.96875 1.79375 2.38125 2.38125C1.79375 2.96875 1.5 3.675 1.5 4.5C1.5 5.325 1.79375 6.03125 2.38125 6.61875C2.96875 7.20625 3.675 7.5 4.5 7.5V7.5"/></svg></button>
              <button type="button" class="icon-btn icon-btn--danger" title="Hapus" aria-label="Hapus Dimas Wicaksono"><svg class="icon" width="12" height="14" viewBox="0 0 12 14" fill="currentColor" aria-hidden="true" focusable="false"><path d="M2.25 13.5C1.8375 13.5 1.48438 13.3531 1.19062 13.0594C0.896875 12.7656 0.75 12.4125 0.75 12V2.25H0V0.75H3.75V0H8.25V0.75H12V2.25H11.25V12C11.25 12.4125 11.1031 12.7656 10.8094 13.0594C10.5156 13.3531 10.1625 13.5 9.75 13.5H2.25V13.5M9.75 2.25H2.25V12V12V12H9.75V12V12V2.25V2.25M3.75 10.5H5.25V3.75H3.75V10.5V10.5M6.75 10.5H8.25V3.75H6.75V10.5V10.5M2.25 2.25V2.25V12V12V12V12V12V12V2.25V2.25"/></svg></button>
              </div>
            </td>
          </tr>
              </tbody>
            </table>
          </div>

          <div class="table-footer">
            <p class="table-footer__info">Menampilkan <strong>5</strong> dari <strong>34</strong> Akun Admin</p>
            <nav class="pager" aria-label="Paginasi">
              <button type="button" class="pager__btn" disabled aria-label="Halaman sebelumnya"><svg class="icon" width="6" height="9" viewBox="0 0 6 9" fill="currentColor" aria-hidden="true" focusable="false"><path d="M4.5 9L0 4.5L4.5 0L5.55 1.05L2.1 4.5L5.55 7.95L4.5 9V9"/></svg></button>
              <button type="button" class="pager__btn is-current" aria-current="page">1</button>
              <button type="button" class="pager__btn">2</button>
              <button type="button" class="pager__btn">3</button>
              <span class="pager__gap" aria-hidden="true">...</span>
              <button type="button" class="pager__btn">7</button>
              <button type="button" class="pager__btn" aria-label="Halaman berikutnya"><svg class="icon" width="6" height="9" viewBox="0 0 6 9" fill="currentColor" aria-hidden="true" focusable="false"><path d="M3.45 4.5L0 1.05L1.05 0L5.55 4.5L1.05 9L0 7.95L3.45 4.5V4.5"/></svg></button>
            </nav>
          </div>
        </section>

      </div>
    </main>
  </div>

<script 
src="{{ asset('js/admin_apk/manajemen_admin.js') }}" defer>
</script></body>
</html>
