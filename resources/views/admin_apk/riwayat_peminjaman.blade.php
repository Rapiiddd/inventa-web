<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Riwayat Peminjaman | INVENTA</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('css/admin_apk/riwayat_peminjaman.css') }}">
</head>
<body>

  <!-- Overlay untuk menutup sidebar di layar kecil -->
  <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

  <!-- ===================== SIDEBAR ===================== -->
  <aside class="sidebar" id="sidebar" aria-label="Navigasi utama">
    <div class="sidebar__top">
      <div class="brand">
        <div class="brand__logo"><svg width="19" height="19" viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M2.75 18.3333C2.24583 18.3333 1.81424 18.1538 1.45521 17.7948C1.09618 17.4358 0.916667 17.0042 0.916667 16.5V6.16459C0.641667 5.99653 0.420139 5.77882 0.252083 5.51146C0.0840278 5.2441 0 4.93472 0 4.58334V1.83334C0 1.32917 0.179514 0.897571 0.538542 0.538544C0.897569 0.179516 1.32917 1.90735e-06 1.83333 1.90735e-06H16.5C17.0042 1.90735e-06 17.4358 0.179516 17.7948 0.538544C18.1538 0.897571 18.3333 1.32917 18.3333 1.83334V4.58334C18.3333 4.93472 18.2493 5.2441 18.0812 5.51146C17.9132 5.77882 17.6917 5.99653 17.4167 6.16459V16.5C17.4167 17.0042 17.2372 17.4358 16.8781 17.7948C16.5191 18.1538 16.0875 18.3333 15.5833 18.3333H2.75V18.3333M2.75 6.41667V16.5V16.5V16.5H15.5833V16.5V16.5V6.41667H2.75V6.41667M1.83333 4.58334H16.5V4.58334V4.58334V1.83334V1.83334V1.83334H1.83333V1.83334V1.83334V4.58334V4.58334V4.58334V4.58334M6.41667 11H11.9167V9.16667H6.41667V11V11M9.16667 11.4583V11.4583V11.4583V11.4583V11.4583V11.4583V11.4583V11.4583V11.4583V11.4583" fill="#DDE1FF"/></svg></div>
        <div class="brand__text">
          <span class="brand__name">INVENTA</span>
          <span class="brand__role">Admin Aplikasi</span>
        </div>
        <button class="sidebar__close" id="sidebarClose" type="button" aria-label="Tutup menu">&times;</button>
      </div>

      <div class="nav-label">Menu Utama</div>

      <nav class="nav">
        <details class="nav__group" open>
          <summary class="nav__link nav__summary">
            <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M7.5 15C5.40278 15 3.62847 14.6771 2.17708 14.0312C0.725694 13.3854 0 12.5972 0 11.6667V3.33333C0 2.41667 0.732639 1.63194 2.19792 0.979167C3.66319 0.326389 5.43056 0 7.5 0C9.56944 0 11.3368 0.326389 12.8021 0.979167C14.2674 1.63194 15 2.41667 15 3.33333V11.6667C15 12.5972 14.2743 13.3854 12.8229 14.0312C11.3715 14.6771 9.59722 15 7.5 15V15M7.5 5.02083C8.73611 5.02083 9.97917 4.84375 11.2292 4.48958C12.4792 4.13542 13.1806 3.75694 13.3333 3.35417C13.1806 2.95139 12.4826 2.56944 11.2396 2.20833C9.99653 1.84722 8.75 1.66667 7.5 1.66667C6.23611 1.66667 4.99653 1.84375 3.78125 2.19792C2.56597 2.55208 1.86111 2.9375 1.66667 3.35417C1.86111 3.77083 2.56597 4.15278 3.78125 4.5C4.99653 4.84722 6.23611 5.02083 7.5 5.02083V5.02083M7.5 9.16667C8.08333 9.16667 8.64583 9.13889 9.1875 9.08333C9.72917 9.02778 10.2465 8.94792 10.7396 8.84375C11.2326 8.73958 11.6979 8.61111 12.1354 8.45833C12.5729 8.30556 12.9722 8.13194 13.3333 7.9375V5.4375C12.9722 5.63194 12.5729 5.80556 12.1354 5.95833C11.6979 6.11111 11.2326 6.23958 10.7396 6.34375C10.2465 6.44792 9.72917 6.52778 9.1875 6.58333C8.64583 6.63889 8.08333 6.66667 7.5 6.66667C6.91667 6.66667 6.34722 6.63889 5.79167 6.58333C5.23611 6.52778 4.71181 6.44792 4.21875 6.34375C3.72569 6.23958 3.26389 6.11111 2.83333 5.95833C2.40278 5.80556 2.01389 5.63194 1.66667 5.4375V7.9375C2.01389 8.13194 2.40278 8.30556 2.83333 8.45833C3.26389 8.61111 3.72569 8.73958 4.21875 8.84375C4.71181 8.94792 5.23611 9.02778 5.79167 9.08333C6.34722 9.13889 6.91667 9.16667 7.5 9.16667V9.16667M7.5 13.3333C8.13889 13.3333 8.78819 13.2847 9.44792 13.1875C10.1076 13.0903 10.7153 12.9618 11.2708 12.8021C11.8264 12.6424 12.2917 12.4618 12.6667 12.2604C13.0417 12.059 13.2639 11.8542 13.3333 11.6458V9.60417C12.9722 9.79861 12.5729 9.97222 12.1354 10.125C11.6979 10.2778 11.2326 10.4062 10.7396 10.5104C10.2465 10.6146 9.72917 10.6944 9.1875 10.75C8.64583 10.8056 8.08333 10.8333 7.5 10.8333C6.91667 10.8333 6.34722 10.8056 5.79167 10.75C5.23611 10.6944 4.71181 10.6146 4.21875 10.5104C3.72569 10.4062 3.26389 10.2778 2.83333 10.125C2.40278 9.97222 2.01389 9.79861 1.66667 9.60417V11.6667C1.73611 11.875 1.95486 12.0764 2.32292 12.2708C2.69097 12.4653 3.15278 12.6424 3.70833 12.8021C4.26389 12.9618 4.875 13.0903 5.54167 13.1875C6.20833 13.2847 6.86111 13.3333 7.5 13.3333V13.3333" fill="#B8C4FF"/></svg>
            <span>Master Data</span>
            <span class="nav__chevron"><svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M4 6L8 10L12 6" stroke-width="2" stroke-linecap="round" stroke="#B8C4FF"/></svg></span>
          </summary>
          <div class="nav__sub">
            <a href="{{ route('manajemen_admin') }}" class="nav__link nav__link--sub"><svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M1.66667 16.6667C1.20833 16.6667 0.815972 16.5035 0.489583 16.1771C0.163194 15.8507 0 15.4583 0 15V5.83333C0 5.375 0.163194 4.98264 0.489583 4.65625C0.815972 4.32986 1.20833 4.16667 1.66667 4.16667H5.83333V1.66667C5.83333 1.20833 5.99653 0.815972 6.32292 0.489583C6.64931 0.163194 7.04167 0 7.5 0H9.16667C9.625 0 10.0174 0.163194 10.3438 0.489583C10.6701 0.815972 10.8333 1.20833 10.8333 1.66667V4.16667H15C15.4583 4.16667 15.8507 4.32986 16.1771 4.65625C16.5035 4.98264 16.6667 5.375 16.6667 5.83333V15C16.6667 15.4583 16.5035 15.8507 16.1771 16.1771C15.8507 16.5035 15.4583 16.6667 15 16.6667H1.66667V16.6667M1.66667 15H15V15V15V5.83333V5.83333V5.83333H10.8333V5.83333C10.8333 6.29167 10.6701 6.68403 10.3438 7.01042C10.0174 7.33681 9.625 7.5 9.16667 7.5H7.5C7.04167 7.5 6.64931 7.33681 6.32292 7.01042C5.99653 6.68403 5.83333 6.29167 5.83333 5.83333V5.83333H1.66667V5.83333V5.83333V15V15V15V15M3.33333 13.3333H8.33333V12.9583C8.33333 12.7222 8.26736 12.5035 8.13542 12.3021C8.00347 12.1007 7.81944 11.9444 7.58333 11.8333C7.30556 11.7083 7.02431 11.6146 6.73958 11.5521C6.45486 11.4896 6.15278 11.4583 5.83333 11.4583C5.51389 11.4583 5.21181 11.4896 4.92708 11.5521C4.64236 11.6146 4.36111 11.7083 4.08333 11.8333C3.84722 11.9444 3.66319 12.1007 3.53125 12.3021C3.39931 12.5035 3.33333 12.7222 3.33333 12.9583V13.3333V13.3333M10 12.0833H13.3333V10.8333H10V12.0833V12.0833M5.83333 10.8333C6.18056 10.8333 6.47569 10.7118 6.71875 10.4688C6.96181 10.2257 7.08333 9.93056 7.08333 9.58333C7.08333 9.23611 6.96181 8.94097 6.71875 8.69792C6.47569 8.45486 6.18056 8.33333 5.83333 8.33333C5.48611 8.33333 5.19097 8.45486 4.94792 8.69792C4.70486 8.94097 4.58333 9.23611 4.58333 9.58333C4.58333 9.93056 4.70486 10.2257 4.94792 10.4688C5.19097 10.7118 5.48611 10.8333 5.83333 10.8333V10.8333M10 9.58333H13.3333V8.33333H10V9.58333V9.58333M7.5 5.83333H9.16667V1.66667H7.5V5.83333V5.83333M8.33333 10.4167V10.4167V10.4167V10.4167V10.4167V10.4167V10.4167V10.4167V10.4167V10.4167V10.4167V10.4167V10.4167V10.4167V10.4167V10.4167V10.4167V10.4167V10.4167V10.4167V10.4167V10.4167" fill="#B8C4FF"/></svg><span>Admin UKM</span></a>
            <a href="{{ route('manajemen_user') }}" class="nav__link nav__link--sub"><svg width="22" height="16" viewBox="0 0 22 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M0 16V13.2C0 12.6333 0.145833 12.1125 0.4375 11.6375C0.729167 11.1625 1.11667 10.8 1.6 10.55C2.63333 10.0333 3.68333 9.64583 4.75 9.3875C5.81667 9.12917 6.9 9 8 9C9.1 9 10.1833 9.12917 11.25 9.3875C12.3167 9.64583 13.3667 10.0333 14.4 10.55C14.8833 10.8 15.2708 11.1625 15.5625 11.6375C15.8542 12.1125 16 12.6333 16 13.2V16H0ZM18 16V13C18 12.2667 17.7958 11.5625 17.3875 10.8875C16.9792 10.2125 16.4 9.63333 15.65 9.15C16.5 9.25 17.3 9.42083 18.05 9.6625C18.8 9.90417 19.5 10.2 20.15 10.55C20.75 10.8833 21.2083 11.2542 21.525 11.6625C21.8417 12.0708 22 12.5167 22 13V16H18ZM8 8C6.9 8 5.95833 7.60833 5.175 6.825C4.39167 6.04167 4 5.1 4 4C4 2.9 4.39167 1.95833 5.175 1.175C5.95833 0.391667 6.9 0 8 0C9.1 0 10.0417 0.391667 10.825 1.175C11.6083 1.95833 12 2.9 12 4C12 5.1 11.6083 6.04167 10.825 6.825C10.0417 7.60833 9.1 8 8 8ZM18 4C18 5.1 17.6083 6.04167 16.825 6.825C16.0417 7.60833 15.1 8 14 8C13.8167 8 13.5833 7.97917 13.3 7.9375C13.0167 7.89583 12.7833 7.85 12.6 7.8C13.05 7.26667 13.3958 6.675 13.6375 6.025C13.8792 5.375 14 4.7 14 4C14 3.3 13.8792 2.625 13.6375 1.975C13.3958 1.325 13.05 0.733333 12.6 0.2C12.8333 0.116667 13.0667 0.0625 13.3 0.0375C13.5333 0.0125 13.7667 0 14 0C15.1 0 16.0417 0.391667 16.825 1.175C17.6083 1.95833 18 2.9 18 4ZM2 14H14V13.2C14 13.0167 13.9542 12.85 13.8625 12.7C13.7708 12.55 13.65 12.4333 13.5 12.35C12.6 11.9 11.6917 11.5625 10.775 11.3375C9.85833 11.1125 8.93333 11 8 11C7.06667 11 6.14167 11.1125 5.225 11.3375C4.30833 11.5625 3.4 11.9 2.5 12.35C2.35 12.4333 2.22917 12.55 2.1375 12.7C2.04583 12.85 2 13.0167 2 13.2V14ZM8 6C8.55 6 9.02083 5.80417 9.4125 5.4125C9.80417 5.02083 10 4.55 10 4C10 3.45 9.80417 2.97917 9.4125 2.5875C9.02083 2.19583 8.55 2 8 2C7.45 2 6.97917 2.19583 6.5875 2.5875C6.19583 2.97917 6 3.45 6 4C6 4.55 6.19583 5.02083 6.5875 5.4125C6.97917 5.80417 7.45 6 8 6Z" fill="#B8C4FF"/></svg><span>User Mahasiswa</span></a>
            <a href="{{ route('ukm_masterdata') }}" class="nav__link nav__link--sub"><svg width="19" height="17" viewBox="0 0 19 17" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M0 16.5V0H9.16667V3.66667H18.3333V16.5H0ZM1.83333 14.6667H7.33333V12.8333H1.83333V14.6667ZM1.83333 11H7.33333V9.16667H1.83333V11ZM1.83333 7.33333H7.33333V5.5H1.83333V7.33333ZM1.83333 3.66667H7.33333V1.83333H1.83333V3.66667ZM9.16667 14.6667H16.5V5.5H9.16667V14.6667ZM11 9.16667V7.33333H14.6667V9.16667H11ZM11 12.8333V11H14.6667V12.8333H11Z" fill="#B8C4FF"/></svg><span>UKM</span></a>
            <a href="{{ route('kategori') }}" class="nav__link nav__link--sub"><svg width="19" height="15" viewBox="0 0 19 15" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M0 14.6667V12.8333H9.16667V14.6667H0ZM2.75 11.9167C2.24583 11.9167 1.81424 11.7372 1.45521 11.3781C1.09618 11.0191 0.916667 10.5875 0.916667 10.0833V1.83333C0.916667 1.32917 1.09618 0.897569 1.45521 0.538542C1.81424 0.179514 2.24583 0 2.75 0H15.5833C16.0875 0 16.5191 0.179514 16.8781 0.538542C17.2372 0.897569 17.4167 1.32917 17.4167 1.83333H2.75V10.0833H9.16667V11.9167H2.75ZM16.5 12.8333V5.5H12.8333V12.8333H16.5ZM12.375 14.6667C11.9931 14.6667 11.6684 14.533 11.401 14.2656C11.1337 13.9983 11 13.6736 11 13.2917V5.04167C11 4.65972 11.1337 4.33507 11.401 4.06771C11.6684 3.80035 11.9931 3.66667 12.375 3.66667H16.9583C17.3403 3.66667 17.6649 3.80035 17.9323 4.06771C18.1997 4.33507 18.3333 4.65972 18.3333 5.04167V13.2917C18.3333 13.6736 18.1997 13.9983 17.9323 14.2656C17.6649 14.533 17.3403 14.6667 16.9583 14.6667H12.375ZM14.6667 7.79167C14.8653 7.79167 15.0295 7.72292 15.1594 7.58542C15.2892 7.44792 15.3542 7.2875 15.3542 7.10417C15.3542 6.90556 15.2892 6.74132 15.1594 6.61146C15.0295 6.4816 14.8653 6.41667 14.6667 6.41667C14.4833 6.41667 14.3229 6.4816 14.1854 6.61146C14.0479 6.74132 13.9792 6.90556 13.9792 7.10417C13.9792 7.2875 14.0479 7.44792 14.1854 7.58542C14.3229 7.72292 14.4833 7.79167 14.6667 7.79167Z" fill="#B8C4FF"/></svg><span>Kategori</span></a>
          </div>
        </details>

        <a href="{{ route('riwayat_peminjaman') }}" class="nav__link nav__link--active" aria-current="page">
          <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M7.5 15C5.58333 15 3.91319 14.3646 2.48958 13.0938C1.06597 11.8229 0.25 10.2361 0.0416667 8.33333H1.75C1.94444 9.77778 2.58681 10.9722 3.67708 11.9167C4.76736 12.8611 6.04167 13.3333 7.5 13.3333C9.125 13.3333 10.5035 12.7674 11.6354 11.6354C12.7674 10.5035 13.3333 9.125 13.3333 7.5C13.3333 5.875 12.7674 4.49653 11.6354 3.36458C10.5035 2.23264 9.125 1.66667 7.5 1.66667C6.54167 1.66667 5.64583 1.88889 4.8125 2.33333C3.97917 2.77778 3.27778 3.38889 2.70833 4.16667H5V5.83333H0V0.833333H1.66667V2.79167C2.375 1.90278 3.23958 1.21528 4.26042 0.729167C5.28125 0.243056 6.36111 0 7.5 0C8.54167 0 9.51736 0.197917 10.4271 0.59375C11.3368 0.989583 12.1285 1.52431 12.8021 2.19792C13.4757 2.87153 14.0104 3.66319 14.4062 4.57292C14.8021 5.48264 15 6.45833 15 7.5C15 8.54167 14.8021 9.51736 14.4062 10.4271C14.0104 11.3368 13.4757 12.1285 12.8021 12.8021C12.1285 13.4757 11.3368 14.0104 10.4271 14.4062C9.51736 14.8021 8.54167 15 7.5 15V15M9.83333 11L6.66667 7.83333V3.33333H8.33333V7.16667L11 9.83333L9.83333 11V11" fill="white"/></svg>
          <span>Riwayat Peminjaman</span>
        </a>

        <a href="{{ route('pengaturan_admin_apk') }}"   class="nav__link nav__link--muted">
          <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M12.9635 5.23695L13.3 6.34631L15 6.00816V8.99184L13.3 8.65369L12.9635 9.76305L12.417 10.7854L13.8582 11.7484L11.7484 13.8582L10.7854 12.417L9.76305 12.9635L8.65369 13.3L8.99184 15H6.00816L6.34631 13.3L5.23695 12.9635L4.21456 12.417L3.25159 13.8582L1.14181 11.7484L2.583 10.7854L2.03652 9.76305L1.7 8.65369L0 8.99184V6.00816L1.7 6.34631L2.03652 5.23695L2.583 4.21456L1.14181 3.25159L3.25159 1.14181L4.21456 2.583L5.23695 2.03652L6.34631 1.7L6.00816 0L8.99184 0L8.65369 1.7L9.76305 2.03652L10.7854 2.583L11.7484 1.14181L13.8582 3.25159L12.417 4.21456L12.9635 5.23695ZM11.8802 5.68566L12.15 6.57506L13.85 6.23691V8.76309L12.15 8.42494L11.8802 9.31434L11.4421 10.134L12.8833 11.097L11.097 12.8833L10.134 11.4421L9.31434 11.8802L8.42494 12.15L8.76309 13.85H6.23691L6.57506 12.15L5.68566 11.8802L4.86599 11.4421L3.90301 12.8833L2.11673 11.097L3.55792 10.134L3.1198 9.31434L2.85 8.42494L1.15 8.76309V6.23691L2.85 6.57506L3.1198 5.68566L3.55792 4.86599L2.11673 3.90301L3.90301 2.11673L4.86599 3.55792L5.68566 3.1198L6.57506 2.85L6.23691 1.15H8.76309L8.42494 2.85L9.31434 3.1198L10.134 3.55792L11.097 2.11673L12.8833 3.90301L11.4421 4.86599L11.8802 5.68566ZM10.3549 7.5C10.3549 6.74285 10.0541 6.0167 9.51869 5.48131C8.9833 4.94592 8.25716 4.64514 7.5 4.64514C6.74285 4.64514 6.0167 4.94592 5.48131 5.48131C4.94592 6.0167 4.64514 6.74285 4.64514 7.5C4.64514 8.25716 4.94592 8.9833 5.48131 9.51869C6.0167 10.0541 6.74285 10.3549 7.5 10.3549C8.25716 10.3549 8.9833 10.0541 9.51869 9.51869C10.0541 8.9833 10.3549 8.25716 10.3549 7.5ZM9.18233 7.5C9.18233 7.05382 9.00508 6.62591 8.68958 6.31042C8.37409 5.99492 7.94618 5.81767 7.5 5.81767C7.05382 5.81767 6.62591 5.99492 6.31042 6.31042C5.99492 6.62591 5.81767 7.05382 5.81767 7.5C5.81767 7.94618 5.99492 8.37409 6.31042 8.68958C6.62591 9.00508 7.05382 9.18233 7.5 9.18233C7.94618 9.18233 8.37409 9.00508 8.68958 8.68958C9.00508 8.37409 9.18233 7.94618 9.18233 7.5Z" fill-rule="evenodd" clip-rule="evenodd" fill="#B8C4FF"/></svg>
          <span>Pengaturan</span>
        </a>
      </nav>
    </div>

    <div class="sidebar__bottom">
      <div class="profile">
        @php
          $authUser = auth()->user();
          $authName = $authUser->nama ?? 'Admin';
          $nameParts = explode(' ', trim($authName));
          $authInitials = strtoupper(substr($nameParts[0], 0, 1) . (isset($nameParts[1]) ? substr($nameParts[1], 0, 1) : ''));
        @endphp
        @if($authUser && $authUser->foto_profil && \Illuminate\Support\Facades\Storage::disk('public')->exists($authUser->foto_profil))
          <img class="profile__avatar" src="{{ asset('storage/' . $authUser->foto_profil) }}" alt="{{ $authName }}" style="width:36px;height:36px;border-radius:8px;object-fit:cover;flex-shrink:0;">
        @else
          <div class="profile__avatar">{{ $authInitials }}</div>
        @endif
        <div class="profile__info">
          <div class="profile__name">{{ $authName }}</div>
          <div class="profile__status"><svg width="6" height="6" viewBox="0 0 6 6" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><rect width="6" height="6" rx="3" fill="#6FFBBE"/></svg><span>Aktif</span></div>
        </div>
        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
          @csrf
          <button type="submit" class="profile__logout" title="Keluar" aria-label="Keluar" style="background:none;border:none;cursor:pointer;padding:0;display:flex;align-items:center;">
            <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M1.5 13.5C1.0875 13.5 0.734375 13.3531 0.440625 13.0594C0.146875 12.7656 0 12.4125 0 12V1.5C0 1.0875 0.146875 0.734375 0.440625 0.440625C0.734375 0.146875 1.0875 0 1.5 0H6.75V1.5H1.5V1.5V1.5V12V12V12H6.75V13.5H1.5V13.5M9.75 10.5L8.71875 9.4125L10.6313 7.5H4.5V6H10.6313L8.71875 4.0875L9.75 3L13.5 6.75L9.75 10.5V10.5" fill="#B8C4FF"/></svg>
          </button>
        </form>
      </div>
    </div>
  </aside>

  <!-- ===================== KONTEN ===================== -->
  <div class="layout">

    <!-- Topbar (hanya tampil di layar kecil) -->
    <header class="topbar">
      <button class="topbar__toggle" id="sidebarToggle" type="button" aria-label="Buka menu" aria-controls="sidebar" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
      <span class="topbar__title">INVENTA</span>
    </header>


    <main class="main">

      <!-- Header + statistik -->
      <section class="card card--header">
        <div class="card__glow"></div>
        <div class="page-head">
          <h1 class="page-title">Riwayat Peminjaman</h1>
          <p class="page-sub">Pantau seluruh aktivitas peminjaman alat dari semua UKM.</p>
        </div>

        <div class="stats">
          <div class="stat">
            <div class="stat__head"><span class="stat__label">Total Peminjaman</span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#00288E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg></div>
            <div class="stat__value">{{ number_format($stats->total, 0, ',', '.') }}</div>
          </div>
          <div class="stat">
            <div class="stat__head"><span class="stat__label">Disetujui</span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#00563A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m8 12 3 3 5-6"/></svg></div>
            <div class="stat__value">{{ number_format($stats->disetujui, 0, ',', '.') }}</div>
          </div>
          <div class="stat">
            <div class="stat__head"><span class="stat__label">Pending</span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#9D4300" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0zM12 9v4M12 17h.01"/></svg></div>
            <div class="stat__value">{{ number_format($stats->pending, 0, ',', '.') }}</div>
          </div>
          <div class="stat">
            <div class="stat__head"><span class="stat__label">Belum Kembali</span><span class="stat__alert">!</span></div>
            <div class="stat__value">{{ number_format($stats->belum_kembali, 0, ',', '.') }}</div>
          </div>
        </div>
      </section>

      <!-- Pencarian & filter -->
      <section class="card card--filters">
        <form method="GET" action="{{ route('riwayat_peminjaman') }}" class="filter-form" id="filterForm">
          @if($grup)<input type="hidden" name="status" value="{{ $grup }}">@endif

          <div class="toolbar">
            <label class="search">
              <span class="search__icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#444653" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg></span>
              <input type="search" name="search" value="{{ $search }}" class="search__input" placeholder="Cari peminjam, NIM, alat, UKM, atau ID Peminjaman..." aria-label="Cari riwayat peminjaman">
            </label>

            <div class="date-range">
              <label class="date-field"><span>Dari</span><input type="date" name="dari" value="{{ $dari }}" max="{{ $sampai ?: '' }}"></label>
              <span class="date-range__sep">–</span>
              <label class="date-field"><span>Sampai</span><input type="date" name="sampai" value="{{ $sampai }}" min="{{ $dari ?: '' }}"></label>
            </div>

            <button type="submit" class="btn-apply">Terapkan</button>
            @if($search !== '' || $dari || $sampai || $grup)
              <a href="{{ route('riwayat_peminjaman') }}" class="btn-reset">Reset</a>
            @endif
          </div>
        </form>

        <div class="chips">
          <span class="chips__label">Filter Status:</span>
          @php $baseQuery = array_filter(['search' => $search, 'dari' => $dari, 'sampai' => $sampai]); @endphp
          <a href="{{ route('riwayat_peminjaman', $baseQuery) }}" class="chip {{ !$grup ? 'chip--active' : '' }}">Semua ({{ number_format($stats->total, 0, ',', '.') }})</a>
          @foreach($labelGrup as $key => $label)
            <a href="{{ route('riwayat_peminjaman', $baseQuery + ['status' => $key]) }}" class="chip {{ $grup === $key ? 'chip--active' : '' }}">{{ $label }} ({{ number_format($jumlahGrup[$key], 0, ',', '.') }})</a>
          @endforeach
        </div>
      </section>

      <!-- Tabel -->
      <section class="card card--table">
        <div class="table-wrap">
          <table class="table">
            <thead>
              <tr>
                <th>Waktu</th>
                <th>Status</th>
                <th>Peminjam</th>
                <th class="col-desc">Deskripsi Aktivitas &amp; Alat</th>
                <th>ID Peminjaman</th>
                <th class="text-right">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse($riwayat as $p)
                @php
                  $status  = strtolower((string) $p->status);
                  $peminjam = $p->peminjam;
                  $alat    = $p->alat;
                  $namaAlat = $alat->nama_alat ?? 'Alat dihapus';
                  $namaUkm = $alat?->ukm?->nama_ukm;
                  $kategori = $alat?->kategori?->nama;
                  $kodeId  = '#PMJ-' . str_pad($p->id, 5, '0', STR_PAD_LEFT);
                  $alasan  = $p->alasan_penolakan ?? $p->alasan ?? $p->catatan ?? null;

                  $tglBuat   = $p->created_at?->copy()->locale('id');
                  $tglPinjam = $p->tanggal_pinjam ? \Illuminate\Support\Carbon::parse($p->tanggal_pinjam)->locale('id') : null;
                  $tglKembali = $p->tanggal_kembali ? \Illuminate\Support\Carbon::parse($p->tanggal_kembali)->locale('id') : null;
                  $durasi = ($tglPinjam && $tglKembali) ? max(1, $tglPinjam->copy()->startOfDay()->diffInDays($tglKembali->copy()->startOfDay())) : null;

                  $map = [
                    'pending'      => ['Pengajuan',    'blue',   '#00288E', 'Mengajukan permohonan peminjaman'],
                    'disetujui'    => ['Disetujui',    'green',  '#00563A', 'Peminjaman disetujui untuk'],
                    'dipinjam'     => ['Dipinjam',     'green',  '#00563A', 'Sedang dipinjam:'],
                    'pengembalian' => ['Pengembalian', 'indigo', '#00288E', 'Mengajukan pengembalian'],
                    'dikembalikan' => ['Dikembalikan', 'teal',   '#006874', 'Telah dikembalikan:'],
                    'selesai'      => ['Selesai',      'teal',   '#006874', 'Peminjaman selesai:'],
                    'terlambat'    => ['Terlambat',    'amber',  '#9D4300', 'Terlambat mengembalikan'],
                    'ditolak'      => ['Penolakan',    'red',    '#BA1A1A', 'Pengajuan ditolak untuk'],
                  ];
                  [$lblStatus, $warna, $dot, $verba] = $map[$status] ?? [ucfirst($status ?: 'Tidak diketahui'), 'indigo', '#00288E', 'Aktivitas peminjaman'];
                @endphp
                <tr>
                  <td class="c-waktu" data-label="Waktu">
                    <span class="mono">{{ $tglBuat?->translatedFormat('d M Y') ?? '-' }}</span>
                    <span class="mono mono--sub">{{ $tglBuat?->format('H:i') ?? '' }} WIB</span>
                  </td>
                  <td class="c-kategori" data-label="Status">
                    <span class="badge badge--{{ $warna }}"><svg width="6" height="6" viewBox="0 0 6 6" aria-hidden="true"><rect width="6" height="6" rx="3" fill="{{ $dot }}"/></svg>{{ $lblStatus }}</span>
                  </td>
                  <td class="c-user" data-label="Peminjam">
                    <div class="user__name">{{ $peminjam->nama ?? 'Pengguna dihapus' }}</div>
                    <div class="user__role">{{ $peminjam?->nim ? 'Mahasiswa (NIM: ' . $peminjam->nim . ')' : 'Pengguna' }}</div>
                  </td>
                  <td class="c-desc" data-label="Deskripsi">
                    <p class="desc">{{ $verba }} <span class="hl">{{ $namaAlat }}</span>@if($namaUkm) dari <strong>{{ $namaUkm }}</strong>@endif</p>
                    <div class="meta">
                      @if($tglPinjam)
                        <span class="meta__item">Pinjam: {{ $tglPinjam->translatedFormat('d M Y') }}</span>
                      @endif
                      @if($tglKembali)
                        <span class="meta__dot">&bull;</span>
                        <span class="meta__item">Kembali: {{ $tglKembali->translatedFormat('d M Y') }}@if($durasi) ({{ $durasi }} hari)@endif</span>
                      @endif
                      @if($kategori)
                        <span class="meta__dot">&bull;</span>
                        <span class="meta__item">Kategori: {{ $kategori }}</span>
                      @endif
                    </div>
                    @if($status === 'ditolak' && $alasan)
                      <div class="alert-reason"><span>Alasan Penolakan: {{ $alasan }}</span></div>
                    @endif
                  </td>
                  <td class="c-id" data-label="ID">
                    <span class="tag mono">{{ $kodeId }}</span>
                  </td>
                  <td class="c-aksi">
                    <button type="button" class="btn-detail js-detail"
                      data-id="{{ $kodeId }}"
                      data-status="{{ $lblStatus }}"
                      data-warna="{{ $warna }}"
                      data-peminjam="{{ $peminjam->nama ?? '-' }}"
                      data-nim="{{ $peminjam->nim ?? '-' }}"
                      data-alat="{{ $namaAlat }}"
                      data-kode="{{ $alat->kode_aset ?? '-' }}"
                      data-ukm="{{ $namaUkm ?? '-' }}"
                      data-kategori="{{ $kategori ?? '-' }}"
                      data-diajukan="{{ $tglBuat?->translatedFormat('d F Y, H:i') ?? '-' }}"
                      data-pinjam="{{ $tglPinjam?->translatedFormat('d F Y, H:i') ?? '-' }}"
                      data-kembali="{{ $tglKembali?->translatedFormat('d F Y, H:i') ?? 'Belum dikembalikan' }}"
                      data-alasan="{{ $status === 'ditolak' ? ($alasan ?? '-') : '' }}">
                      Detail &rsaquo;
                    </button>
                  </td>
                </tr>
              @empty
                <tr class="row-empty">
                  <td colspan="6">
                    <div class="empty">
                      <div class="empty__title">Belum ada riwayat peminjaman</div>
                      <div class="empty__text">Tidak ada data yang cocok dengan pencarian atau filter yang dipilih.</div>
                    </div>
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <!-- Footer & paginasi -->
        <div class="table-footer">
          <p class="table-footer__info">Menampilkan {{ $riwayat->firstItem() ?? 0 }} - {{ $riwayat->lastItem() ?? 0 }} dari {{ number_format($riwayat->total(), 0, ',', '.') }} peminjaman</p>
          @if($riwayat->hasPages())
            <nav class="pagination" aria-label="Paginasi">
              @if($riwayat->onFirstPage())
                <button type="button" class="page-btn page-btn--icon" disabled aria-label="Sebelumnya">&lsaquo;</button>
              @else
                <a class="page-btn page-btn--icon" href="{{ $riwayat->previousPageUrl() }}" aria-label="Sebelumnya">&lsaquo;</a>
              @endif

              @foreach($riwayat->linkCollection()->slice(1, -1) as $link)
                @if($link['url'] === null)
                  <span class="page-dots">…</span>
                @elseif($link['active'])
                  <span class="page-btn page-btn--active" aria-current="page">{{ $link['label'] }}</span>
                @else
                  <a class="page-btn" href="{{ $link['url'] }}">{{ $link['label'] }}</a>
                @endif
              @endforeach

              @if($riwayat->hasMorePages())
                <a class="page-btn page-btn--icon" href="{{ $riwayat->nextPageUrl() }}" aria-label="Berikutnya">&rsaquo;</a>
              @else
                <button type="button" class="page-btn page-btn--icon" disabled aria-label="Berikutnya">&rsaquo;</button>
              @endif
            </nav>
          @endif
        </div>
      </section>

    </main>
  </div>

  <!-- Modal detail -->
  <dialog class="modal" id="detailModal" aria-labelledby="modalTitle">
    <div class="modal__head">
      <div>
        <h2 class="modal__title" id="modalTitle">Detail Peminjaman</h2>
        <span class="tag mono" id="mId"></span>
      </div>
      <button type="button" class="modal__close" id="modalClose" aria-label="Tutup">&times;</button>
    </div>
    <div class="modal__body">
      <div class="modal__status"><span class="badge" id="mStatus"></span></div>
      <dl class="detail">
        <div><dt>Peminjam</dt><dd id="mPeminjam"></dd></div>
        <div><dt>NIM</dt><dd id="mNim"></dd></div>
        <div><dt>Alat</dt><dd id="mAlat"></dd></div>
        <div><dt>Kode Aset</dt><dd id="mKode"></dd></div>
        <div><dt>UKM</dt><dd id="mUkm"></dd></div>
        <div><dt>Kategori</dt><dd id="mKategori"></dd></div>
        <div><dt>Diajukan</dt><dd id="mDiajukan"></dd></div>
        <div><dt>Tanggal Pinjam</dt><dd id="mPinjam"></dd></div>
        <div class="detail__wide"><dt>Tanggal Kembali</dt><dd id="mKembali"></dd></div>
      </dl>
      <div class="alert-reason" id="mAlasanWrap" hidden><span>Alasan Penolakan: <span id="mAlasan"></span></span></div>
    </div>
  </dialog>

  <script>
    // Buka / tutup sidebar pada layar kecil
    (function () {
      var body = document.body;
      var toggle = document.getElementById('sidebarToggle');
      var closeBtn = document.getElementById('sidebarClose');
      var backdrop = document.getElementById('sidebarBackdrop');

      function setOpen(open) {
        body.classList.toggle('sidebar-open', open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      }

      toggle.addEventListener('click', function () { setOpen(!body.classList.contains('sidebar-open')); });
      closeBtn.addEventListener('click', function () { setOpen(false); });
      backdrop.addEventListener('click', function () { setOpen(false); });
      document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setOpen(false); });
      window.addEventListener('resize', function () { if (window.innerWidth > 1024) setOpen(false); });
    })();

    // Modal detail peminjaman
    (function () {
      var modal = document.getElementById('detailModal');
      var set = function (id, v) { document.getElementById(id).textContent = v; };

      document.querySelectorAll('.js-detail').forEach(function (btn) {
        btn.addEventListener('click', function () {
          var d = btn.dataset;
          set('mId', d.id); set('mPeminjam', d.peminjam); set('mNim', d.nim);
          set('mAlat', d.alat); set('mKode', d.kode); set('mUkm', d.ukm);
          set('mKategori', d.kategori); set('mDiajukan', d.diajukan);
          set('mPinjam', d.pinjam); set('mKembali', d.kembali);
          var s = document.getElementById('mStatus');
          s.textContent = d.status; s.className = 'badge badge--' + d.warna;
          var wrap = document.getElementById('mAlasanWrap');
          wrap.hidden = !d.alasan; set('mAlasan', d.alasan);
          modal.showModal();
        });
      });
      document.getElementById('modalClose').addEventListener('click', function () { modal.close(); });
      modal.addEventListener('click', function (e) { if (e.target === modal) modal.close(); });
    })();
  </script>
</body>
</html>
