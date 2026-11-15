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
        <h1 class="page-title">Riwayat Peminjaman</h1>

        <div class="stats">
          <div class="stat">
            <div class="stat__head"><span class="stat__label">Total Peminjaman</span><svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M1.5 15C1.0875 15 0.734375 14.8531 0.440625 14.5594C0.146875 14.2656 0 13.9125 0 13.5V3C0 2.5875 0.146875 2.23438 0.440625 1.94062C0.734375 1.64687 1.0875 1.5 1.5 1.5H2.25V0H3.75V1.5H9.75V0H11.25V1.5H12C12.4125 1.5 12.7656 1.64687 13.0594 1.94062C13.3531 2.23438 13.5 2.5875 13.5 3V13.5C13.5 13.9125 13.3531 14.2656 13.0594 14.5594C12.7656 14.8531 12.4125 15 12 15H1.5V15M1.5 13.5H12V13.5V13.5V6H1.5V13.5V13.5V13.5V13.5M1.5 4.5H12V3V3V3H1.5V3V3V4.5V4.5M1.5 4.5V3V3V3V3V3V3V4.5V4.5V4.5M3 9V7.5H10.5V9H3V9M3 12V10.5H8.25V12H3V12" fill="#00288E"/></svg></div>
            <div class="stat__value">1.248</div>
          </div>
          <div class="stat">
            <div class="stat__head"><span class="stat__label">Approval</span><svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M5.7 15.75L4.275 13.35L1.575 12.75L1.8375 9.975L0 7.875L1.8375 5.775L1.575 3L4.275 2.4L5.7 0L8.25 1.0875L10.8 0L12.225 2.4L14.925 3L14.6625 5.775L16.5 7.875L14.6625 9.975L14.925 12.75L12.225 13.35L10.8 15.75L8.25 14.6625L5.7 15.75V15.75M6.3375 13.8375L8.25 13.0125L10.2 13.8375L11.25 12.0375L13.3125 11.55L13.125 9.45L14.5125 7.875L13.125 6.2625L13.3125 4.1625L11.25 3.7125L10.1625 1.9125L8.25 2.7375L6.3 1.9125L5.25 3.7125L3.1875 4.1625L3.375 6.2625L1.9875 7.875L3.375 9.45L3.1875 11.5875L5.25 12.0375L6.3375 13.8375V13.8375M8.25 7.875V7.875V7.875V7.875V7.875V7.875V7.875V7.875V7.875V7.875V7.875V7.875V7.875V7.875V7.875V7.875V7.875V7.875V7.875V7.875V7.875V7.875M7.4625 10.5375L11.7 6.3L10.65 5.2125L7.4625 8.4L5.85 6.825L4.8 7.875L7.4625 10.5375V10.5375" fill="#00563A"/></svg></div>
            <div class="stat__value">342</div>
          </div>
          <div class="stat">
            <div class="stat__head"><span class="stat__label">Pending</span><svg width="17" height="15" viewBox="0 0 17 15" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M0 14.25L8.25 0L16.5 14.25H0V14.25M2.5875 12.75H13.9125L8.25 3L2.5875 12.75V12.75M8.25 12C8.4625 12 8.64062 11.9281 8.78438 11.7844C8.92813 11.6406 9 11.4625 9 11.25C9 11.0375 8.92813 10.8594 8.78438 10.7156C8.64062 10.5719 8.4625 10.5 8.25 10.5C8.0375 10.5 7.85938 10.5719 7.71562 10.7156C7.57187 10.8594 7.5 11.0375 7.5 11.25C7.5 11.4625 7.57187 11.6406 7.71562 11.7844C7.85938 11.9281 8.0375 12 8.25 12V12M7.5 9.75H9V6H7.5V9.75V9.75M8.25 7.875V7.875V7.875V7.875V7.875" fill="#9D4300"/></svg></div>
            <div class="stat__value">14</div>
          </div>
          <div class="stat">
            <div class="stat__head"><span class="stat__label">Belum Kembali</span><span class="stat__alert">!</span></div>
            <div class="stat__value">1</div>
          </div>
        </details>
      </section>

      <!-- Pencarian & filter -->
      <section class="card card--filters">
        <div class="toolbar">
          <label class="search">
            <span class="search__icon"><svg width="14" height="18" viewBox="0 0 14 18" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M12.45 13.5L7.725 8.775C7.35 9.075 6.91875 9.3125 6.43125 9.4875C5.94375 9.6625 5.425 9.75 4.875 9.75C3.5125 9.75 2.35938 9.27813 1.41562 8.33438C0.471875 7.39063 0 6.2375 0 4.875C0 3.5125 0.471875 2.35938 1.41562 1.41562C2.35938 0.471875 3.5125 0 4.875 0C6.2375 0 7.39063 0.471875 8.33438 1.41562C9.27813 2.35938 9.75 3.5125 9.75 4.875C9.75 5.425 9.6625 5.94375 9.4875 6.43125C9.3125 6.91875 9.075 7.35 8.775 7.725L13.5 12.45L12.45 13.5V13.5M4.875 8.25C5.8125 8.25 6.60938 7.92188 7.26562 7.26562C7.92188 6.60938 8.25 5.8125 8.25 4.875C8.25 3.9375 7.92188 3.14062 7.26562 2.48438C6.60938 1.82812 5.8125 1.5 4.875 1.5C3.9375 1.5 3.14062 1.82812 2.48438 2.48438C1.82812 3.14062 1.5 3.9375 1.5 4.875C1.5 5.8125 1.82812 6.60938 2.48438 7.26562C3.14062 7.92188 3.9375 8.25 4.875 8.25V8.25" fill="#444653"/></svg></span>
            <input type="search" class="search__input" placeholder="Cari user,kategori, atau ID Peminjaman...">
          </label>
          <button type="button" class="btn-date">
            <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M1.5 15C1.0875 15 0.734375 14.8531 0.440625 14.5594C0.146875 14.2656 0 13.9125 0 13.5V3C0 2.5875 0.146875 2.23438 0.440625 1.94062C0.734375 1.64687 1.0875 1.5 1.5 1.5H2.25V0H3.75V1.5H9.75V0H11.25V1.5H12C12.4125 1.5 12.7656 1.64687 13.0594 1.94062C13.3531 2.23438 13.5 2.5875 13.5 3V13.5C13.5 13.9125 13.3531 14.2656 13.0594 14.5594C12.7656 14.8531 12.4125 15 12 15H1.5V15M1.5 13.5H12V13.5V13.5V6H1.5V13.5V13.5V13.5V13.5M1.5 4.5H12V3V3V3H1.5V3V3V4.5V4.5M1.5 4.5V3V3V3V3V3V3V4.5V4.5V4.5" fill="#444653"/></svg>
            <span>Hari ini (26 Sep 2024)</span>
            <svg width="8" height="5" viewBox="0 0 8 5" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M4 4.93333L0 0.933333L0.933333 0L4 3.06667L7.06667 0L8 0.933333L4 4.93333V4.93333" fill="#444653"/></svg>
          </button>
        </div>

        <div class="chips">
          <span class="chips__label">Filter Kategori:</span>
          <button type="button" class="chip chip--active">Semua Aktivitas (1,248)</button>
          <button type="button" class="chip">Approval (342)</button>
          <button type="button" class="chip">Peminjaman (589)</button>
          <button type="button" class="chip">Master Data (214)</button>
          <button type="button" class="chip">Autentikasi &amp; Akun (103)</button>
        </div>
      </section>

      <!-- Tabel -->
      <section class="card card--table">
        <div class="table-wrap">
          <table class="table">
            <thead>
              <tr>
                <th>Waktu</th>
                <th>Kategori</th>
                <th>Pengguna</th>
                <th class="col-desc">Deskripsi Aktivitas &amp; Objek Target</th>
                <th>ID Peminjaman</th>
                <th class="text-right">Aksi</th>
              </tr>
            </thead>
            <tbody>

              <!-- Baris 1 -->
              <tr>
                <td class="c-waktu" data-label="Waktu">
                  <span class="mono">26 September 2026</span>
                </td>
                <td class="c-kategori" data-label="Kategori">
                  <span class="badge badge--green"><svg width="6" height="6" viewBox="0 0 6 6" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><rect width="6" height="6" rx="3" fill="#00563A"/></svg>Approval</span>
                </td>
                <td class="c-user" data-label="Pengguna">
                  <div class="user__name">Achmad Hanafi</div>
                  <div class="user__role">Admin UKM Fotografi</div>
                </td>
                <td class="c-desc" data-label="Deskripsi">
                  <p class="desc">Menyetujui pengajuan peminjaman <span class="hl">Kamera DSLR Canon EOS 80D</span> oleh peminjam Raffael Deannova (NIM: 2104111)</p>
                  <div class="meta">
                    <span class="meta__item"><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M7.75833 8.575L8.575 7.75833L6.41667 5.6V2.91667H5.25V6.06667L7.75833 8.575V8.575M5.83333 11.6667C5.02639 11.6667 4.26806 11.5135 3.55833 11.2073C2.84861 10.901 2.23125 10.4854 1.70625 9.96042C1.18125 9.43542 0.765625 8.81806 0.459375 8.10833C0.153125 7.39861 0 6.64028 0 5.83333C0 5.02639 0.153125 4.26806 0.459375 3.55833C0.765625 2.84861 1.18125 2.23125 1.70625 1.70625C2.23125 1.18125 2.84861 0.765625 3.55833 0.459375C4.26806 0.153125 5.02639 0 5.83333 0C6.64028 0 7.39861 0.153125 8.10833 0.459375C8.81806 0.765625 9.43542 1.18125 9.96042 1.70625C10.4854 2.23125 10.901 2.84861 11.2073 3.55833C11.5135 4.26806 11.6667 5.02639 11.6667 5.83333C11.6667 6.64028 11.5135 7.39861 11.2073 8.10833C10.901 8.81806 10.4854 9.43542 9.96042 9.96042C9.43542 10.4854 8.81806 10.901 8.10833 11.2073C7.39861 11.5135 6.64028 11.6667 5.83333 11.6667V11.6667M5.83333 5.83333V5.83333V5.83333V5.83333V5.83333V5.83333V5.83333V5.83333V5.83333V5.83333M5.83333 10.5C7.12639 10.5 8.22743 10.0455 9.13646 9.13646C10.0455 8.22743 10.5 7.12639 10.5 5.83333C10.5 4.54028 10.0455 3.43924 9.13646 2.53021C8.22743 1.62118 7.12639 1.16667 5.83333 1.16667C4.54028 1.16667 3.43924 1.62118 2.53021 2.53021C1.62118 3.43924 1.16667 4.54028 1.16667 5.83333C1.16667 7.12639 1.62118 8.22743 2.53021 9.13646C3.43924 10.0455 4.54028 10.5 5.83333 10.5V10.5" fill="#444653"/></svg>Durasi: 3 Hari (27-30 Sep)</span>
                    <span class="meta__dot">&bull;</span>
                    <span class="meta__item"><svg width="11" height="12" viewBox="0 0 11 12" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M4.43333 8.77917L8.54583 4.66667L7.72917 3.85L4.43333 7.14583L2.77083 5.48333L1.95417 6.3L4.43333 8.77917V8.77917M1.16667 11.6667C0.845833 11.6667 0.571181 11.5524 0.342708 11.324C0.114236 11.0955 0 10.8208 0 10.5V2.33333C0 2.0125 0.114236 1.73785 0.342708 1.50937C0.571181 1.2809 0.845833 1.16667 1.16667 1.16667H3.61667C3.74306 0.816667 3.95451 0.534722 4.25104 0.320833C4.54757 0.106944 4.88056 0 5.25 0C5.61944 0 5.95243 0.106944 6.24896 0.320833C6.54549 0.534722 6.75694 0.816667 6.88333 1.16667H9.33333C9.65417 1.16667 9.92882 1.2809 10.1573 1.50937C10.3858 1.73785 10.5 2.0125 10.5 2.33333V10.5C10.5 10.8208 10.3858 11.0955 10.1573 11.324C9.92882 11.5524 9.65417 11.6667 9.33333 11.6667H1.16667V11.6667M1.16667 10.5H9.33333V10.5V10.5V2.33333V2.33333V2.33333H1.16667V2.33333V2.33333V10.5V10.5V10.5V10.5M5.25 1.89583C5.37639 1.89583 5.4809 1.85451 5.56354 1.77188C5.64618 1.68924 5.6875 1.58472 5.6875 1.45833C5.6875 1.33194 5.64618 1.22743 5.56354 1.14479C5.4809 1.06215 5.37639 1.02083 5.25 1.02083C5.12361 1.02083 5.0191 1.06215 4.93646 1.14479C4.85382 1.22743 4.8125 1.33194 4.8125 1.45833C4.8125 1.58472 4.85382 1.68924 4.93646 1.77188C5.0191 1.85451 5.12361 1.89583 5.25 1.89583V1.89583M1.16667 10.5V10.5V10.5V2.33333V2.33333V2.33333V2.33333V2.33333V2.33333V10.5V10.5V10.5V10.5V10.5" fill="#444653"/></svg>Status Berkas: Lengkap</span>
                  </div>
                </td>
                <td class="c-id" data-label="ID">
                  <span class="tag mono">#REQ-2024-0981</span>
                </td>
                <td class="c-aksi">
                  <a href="#" class="btn-detail">Detail <svg width="5" height="8" viewBox="0 0 5 8" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M3.06667 4L0 0.933333L0.933333 0L4.93333 4L0.933333 8L0 7.06667L3.06667 4V4" fill="#131B2E"/></svg></a>
                </td>
              </tr>

              <!-- Baris 2 -->
              <tr>
                <td class="c-waktu" data-label="Waktu">
                  <span class="mono">26 September 2026</span>
                </td>
                <td class="c-kategori" data-label="Kategori">
                  <span class="badge badge--blue"><svg width="6" height="6" viewBox="0 0 6 6" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><rect width="6" height="6" rx="3" fill="#00288E"/></svg>Pengajuan</span>
                </td>
                <td class="c-user" data-label="Pengguna">
                  <div class="user__name">Raffael Deannova</div>
                  <div class="user__role">Mahasiswa (NIM: 2104111)</div>
                </td>
                <td class="c-desc" data-label="Deskripsi">
                  <p class="desc">Mengajukan permohonan peminjaman unit <span class="hl">Kamera DSLR &amp; Tripod</span> untuk kegiatan pameran UKM Fotografi</p>
                  <div class="meta">
                    <span class="meta__item"><svg width="10" height="12" viewBox="0 0 10 12" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M2.33333 9.33333H7V8.16667H2.33333V9.33333V9.33333M2.33333 7H7V5.83333H2.33333V7V7M1.16667 11.6667C0.845833 11.6667 0.571181 11.5524 0.342708 11.324C0.114236 11.0955 0 10.8208 0 10.5V1.16667C0 0.845833 0.114236 0.571181 0.342708 0.342708C0.571181 0.114236 0.845833 0 1.16667 0H5.83333L9.33333 3.5V10.5C9.33333 10.8208 9.2191 11.0955 8.99063 11.324C8.76215 11.5524 8.4875 11.6667 8.16667 11.6667H1.16667V11.6667M5.25 4.08333V1.16667H1.16667V1.16667V1.16667V10.5V10.5V10.5H8.16667V10.5V10.5V4.08333H5.25V4.08333M1.16667 1.16667V1.16667V4.08333V4.08333V1.16667V4.08333V4.08333V10.5V10.5V10.5V10.5V10.5V10.5V1.16667V1.16667V1.16667V1.16667" fill="#444653"/></svg>Surat Rekomendasi Terlampir</span>
                  </div>
                </td>
                <td class="c-id" data-label="ID">
                  <span class="tag mono">#REQ-2024-0981</span>
                </td>
                <td class="c-aksi">
                  <a href="#" class="btn-detail">Detail <svg width="5" height="8" viewBox="0 0 5 8" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M3.06667 4L0 0.933333L0.933333 0L4.93333 4L0.933333 8L0 7.06667L3.06667 4V4" fill="#131B2E"/></svg></a>
                </td>
              </tr>

              <!-- Baris 3 -->
              <tr>
                <td class="c-waktu" data-label="Waktu">
                  <span class="mono">22 September 2026</span>
                </td>
                <td class="c-kategori" data-label="Kategori">
                  <span class="badge badge--indigo"><svg width="6" height="6" viewBox="0 0 6 6" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><rect width="6" height="6" rx="3" fill="#00288E"/></svg>Inventory</span>
                </td>
                <td class="c-user" data-label="Pengguna">
                  <div class="user__name">Haqqi Raya</div>
                  <div class="user__role">Admin UKM Musik</div>
                </td>
                <td class="c-desc" data-label="Deskripsi">
                  <p class="desc">Menambahkan unit alat inventaris baru ke katalog UKM Musik: <span class="hl">Sound Mixer Audio Yamaha MG12XU</span> (Total 5 Unit Baru)</p>
                  <div class="meta">
                    <span class="meta__item"><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M11.3167 7.14583L7.14583 11.3167C7.02917 11.4333 6.89792 11.5208 6.75208 11.5792C6.60625 11.6375 6.46042 11.6667 6.31458 11.6667C6.16875 11.6667 6.02292 11.6375 5.87708 11.5792C5.73125 11.5208 5.6 11.4333 5.48333 11.3167L0.335417 6.16875C0.228472 6.06181 0.145833 5.93785 0.0875 5.79688C0.0291667 5.6559 0 5.50764 0 5.35208V1.16667C0 0.845833 0.114236 0.571181 0.342708 0.342708C0.571181 0.114236 0.845833 0 1.16667 0H5.35208C5.50764 0 5.65833 0.0315972 5.80417 0.0947917C5.95 0.157986 6.07639 0.243056 6.18333 0.35L11.3167 5.49792C11.4333 5.61458 11.5184 5.74583 11.5719 5.89167C11.6253 6.0375 11.6521 6.18333 11.6521 6.32917C11.6521 6.475 11.6253 6.6184 11.5719 6.75938C11.5184 6.90035 11.4333 7.02917 11.3167 7.14583V7.14583M6.31458 10.5L10.4854 6.32917V6.32917V6.32917L5.3375 1.16667H1.16667V1.16667V1.16667V5.3375V5.3375V5.3375L6.31458 10.5V10.5V10.5V10.5M2.625 3.5C2.86806 3.5 3.07465 3.41493 3.24479 3.24479C3.41493 3.07465 3.5 2.86806 3.5 2.625C3.5 2.38194 3.41493 2.17535 3.24479 2.00521C3.07465 1.83507 2.86806 1.75 2.625 1.75C2.38194 1.75 2.17535 1.83507 2.00521 2.00521C1.83507 2.17535 1.75 2.38194 1.75 2.625C1.75 2.86806 1.83507 3.07465 2.00521 3.24479C2.17535 3.41493 2.38194 3.5 2.625 3.5V3.5M5.83333 5.83333V5.83333V5.83333V5.83333V5.83333V5.83333V5.83333V5.83333V5.83333V5.83333V5.83333V5.83333V5.83333V5.83333V5.83333" fill="#444653"/></svg>Kategori: Audio Pro</span>
                    <span class="meta__dot">&bull;</span>
                    <span class="meta__item"><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M1.75 9.33333V5.25H2.91667V9.33333H1.75V9.33333M5.25 9.33333V5.25H6.41667V9.33333H5.25V9.33333M0 11.6667V10.5H11.6667V11.6667H0V11.6667M8.75 9.33333V5.25H9.91667V9.33333H8.75V9.33333M0 4.08333V2.91667L5.83333 0L11.6667 2.91667V4.08333H0V4.08333M2.59583 2.91667H5.83333H9.07083H2.59583V2.91667M2.59583 2.91667H9.07083L5.83333 1.3125L2.59583 2.91667V2.91667" fill="#444653"/></svg>Sumber: Hibah Rektorat 2024</span>
                  </div>
                </td>
                <td class="c-id" data-label="ID">
                  <span class="tag mono">#INV-MUS-042</span>
                </td>
                <td class="c-aksi">
                  <a href="#" class="btn-detail">Detail <svg width="5" height="8" viewBox="0 0 5 8" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M3.06667 4L0 0.933333L0.933333 0L4.93333 4L0.933333 8L0 7.06667L3.06667 4V4" fill="#131B2E"/></svg></a>
                </td>
              </tr>

              <!-- Baris 4 -->
              <tr>
                <td class="c-waktu" data-label="Waktu">
                  <span class="mono">20 September 2026</span>
                </td>
                <td class="c-kategori" data-label="Kategori">
                  <span class="badge badge--red"><svg width="6" height="6" viewBox="0 0 6 6" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><rect width="6" height="6" rx="3" fill="#BA1A1A"/></svg>Penolakan</span>
                </td>
                <td class="c-user" data-label="Pengguna">
                  <div class="user__name">Rafid A.</div>
                  <div class="user__role">Admin UKM Olahraga</div>
                </td>
                <td class="c-desc" data-label="Deskripsi">
                  <p class="desc">Menolak pengajuan sewa alat <span class="hl">Matras Senam Lantai (Set 8pcs)</span> oleh Siti Nurhaliza</p>
                  <div class="alert-reason">
                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M6 10H7.33333V6H6V10V10M6.66667 4.66667C6.85556 4.66667 7.01389 4.60278 7.14167 4.475C7.26944 4.34722 7.33333 4.18889 7.33333 4C7.33333 3.81111 7.26944 3.65278 7.14167 3.525C7.01389 3.39722 6.85556 3.33333 6.66667 3.33333C6.47778 3.33333 6.31944 3.39722 6.19167 3.525C6.06389 3.65278 6 3.81111 6 4C6 4.18889 6.06389 4.34722 6.19167 4.475C6.31944 4.60278 6.47778 4.66667 6.66667 4.66667V4.66667M6.66667 13.3333C5.74444 13.3333 4.87778 13.1583 4.06667 12.8083C3.25556 12.4583 2.55 11.9833 1.95 11.3833C1.35 10.7833 0.875 10.0778 0.525 9.26667C0.175 8.45555 0 7.58889 0 6.66667C0 5.74444 0.175 4.87778 0.525 4.06667C0.875 3.25556 1.35 2.55 1.95 1.95C2.55 1.35 3.25556 0.875 4.06667 0.525C4.87778 0.175 5.74444 0 6.66667 0C7.58889 0 8.45555 0.175 9.26667 0.525C10.0778 0.875 10.7833 1.35 11.3833 1.95C11.9833 2.55 12.4583 3.25556 12.8083 4.06667C13.1583 4.87778 13.3333 5.74444 13.3333 6.66667C13.3333 7.58889 13.1583 8.45555 12.8083 9.26667C12.4583 10.0778 11.9833 10.7833 11.3833 11.3833C10.7833 11.9833 10.0778 12.4583 9.26667 12.8083C8.45555 13.1583 7.58889 13.3333 6.66667 13.3333V13.3333M6.66667 12C8.15556 12 9.41667 11.4833 10.45 10.45C11.4833 9.41667 12 8.15556 12 6.66667C12 5.17778 11.4833 3.91667 10.45 2.88333C9.41667 1.85 8.15556 1.33333 6.66667 1.33333C5.17778 1.33333 3.91667 1.85 2.88333 2.88333C1.85 3.91667 1.33333 5.17778 1.33333 6.66667C1.33333 8.15556 1.85 9.41667 2.88333 10.45C3.91667 11.4833 5.17778 12 6.66667 12V12M6.66667 6.66667V6.66667V6.66667V6.66667V6.66667V6.66667V6.66667V6.66667V6.66667V6.66667" fill="#93000A"/></svg>
                    <span>Alasan Penolakan: Bentrok Jadwal Kompetisi POMDA Wilayah II</span>
                  </div>
                </td>
                <td class="c-id" data-label="ID">
                  <span class="tag mono">#REQ-2024-0974</span>
                </td>
                <td class="c-aksi">
                  <a href="#" class="btn-detail">Detail <svg width="5" height="8" viewBox="0 0 5 8" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M3.06667 4L0 0.933333L0.933333 0L4.93333 4L0.933333 8L0 7.06667L3.06667 4V4" fill="#131B2E"/></svg></a>
                </td>
              </tr>

            </tbody>
          </table>
        </div>

        <!-- Paginasi -->
        <nav class="pagination" aria-label="Paginasi">
          <button type="button" class="page-btn page-btn--icon" disabled aria-label="Sebelumnya"><svg width="6" height="9" viewBox="0 0 6 9" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M4.5 9L0 4.5L4.5 0L5.55 1.05L2.1 4.5L5.55 7.95L4.5 9V9" fill="#444653"/></svg></button>
          <button type="button" class="page-btn page-btn--active" aria-current="page">1</button>
          <button type="button" class="page-btn">2</button>
          <button type="button" class="page-btn">3</button>
          <span class="page-dots">...</span>
          <button type="button" class="page-btn">208</button>
          <button type="button" class="page-btn page-btn--icon" aria-label="Berikutnya"><svg width="6" height="9" viewBox="0 0 6 9" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M3.45 4.5L0 1.05L1.05 0L5.55 4.5L1.05 9L0 7.95L3.45 4.5V4.5" fill="#131B2E"/></svg></button>
        </nav>
      </section>

    </main>
  </div>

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
  </script>
</body>
</html>
