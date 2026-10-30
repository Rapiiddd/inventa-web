<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pengaturan | INVENTA Admin Aplikasi</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=JetBrains+Mono:wght@600&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/admin_apk/pengaturan_admin_apk.css') }}">
  @vite(['resources/js/app.js'])
</head>
<body>
@php
  $initials = collect(explode(' ', $user->nama))->take(2)->map(fn($w) => strtoupper($w[0] ?? ''))->implode('');
@endphp
<svg xmlns="http://www.w3.org/2000/svg" style="display:none" aria-hidden="true">
  <symbol id="i-camera" viewBox="0 0 15 14"><path d="M7.5 10.875C8.4375 10.875 9.23438 10.5469 9.89062 9.89062C10.5469 9.23438 10.875 8.4375 10.875 7.5C10.875 6.5625 10.5469 5.76562 9.89062 5.10938C9.23438 4.45312 8.4375 4.125 7.5 4.125C6.5625 4.125 5.76562 4.45312 5.10938 5.10938C4.45312 5.76562 4.125 6.5625 4.125 7.5C4.125 8.4375 4.45312 9.23438 5.10938 9.89062C5.76562 10.5469 6.5625 10.875 7.5 10.875V10.875M7.5 9.375C6.975 9.375 6.53125 9.19375 6.16875 8.83125C5.80625 8.46875 5.625 8.025 5.625 7.5C5.625 6.975 5.80625 6.53125 6.16875 6.16875C6.53125 5.80625 6.975 5.625 7.5 5.625C8.025 5.625 8.46875 5.80625 8.83125 6.16875C9.19375 6.53125 9.375 6.975 9.375 7.5C9.375 8.025 9.19375 8.46875 8.83125 8.83125C8.46875 9.19375 8.025 9.375 7.5 9.375V9.375M1.5 13.5C1.0875 13.5 0.734375 13.3531 0.440625 13.0594C0.146875 12.7656 0 12.4125 0 12V3C0 2.5875 0.146875 2.23438 0.440625 1.94062C0.734375 1.64687 1.0875 1.5 1.5 1.5H3.8625L5.25 0H9.75L11.1375 1.5H13.5C13.9125 1.5 14.2656 1.64687 14.5594 1.94062C14.8531 2.23438 15 2.5875 15 3V12C15 12.4125 14.8531 12.7656 14.5594 13.0594C14.2656 13.3531 13.9125 13.5 13.5 13.5H1.5V13.5M1.5 12H13.5V12V12V3V3V3H10.4625L9.09375 1.5H5.90625L4.5375 3H1.5V3V3V12V12V12V12M7.5 7.5V7.5V7.5V7.5V7.5V7.5V7.5V7.5V7.5V7.5V7.5V7.5V7.5V7.5V7.5V7.5V7.5V7.5" fill="currentColor"/></symbol>
  <symbol id="i-pencil" viewBox="0 0 12 12"><path d="M1.33333 10.6667H2.28333L8.8 4.15L7.85 3.2L1.33333 9.71667V10.6667V10.6667M0 12V9.16667L8.8 0.383333C8.93333 0.261111 9.08056 0.166667 9.24167 0.1C9.40278 0.0333333 9.57222 0 9.75 0C9.92778 0 10.1 0.0333333 10.2667 0.1C10.4333 0.166667 10.5778 0.266667 10.7 0.4L11.6167 1.33333C11.75 1.45556 11.8472 1.6 11.9083 1.76667C11.9694 1.93333 12 2.1 12 2.26667C12 2.44444 11.9694 2.61389 11.9083 2.775C11.8472 2.93611 11.75 3.08333 11.6167 3.21667L2.83333 12H0V12M10.6667 2.26667V2.26667L9.73333 1.33333V1.33333L10.6667 2.26667V2.26667M8.31667 3.68333L7.85 3.2V3.2L8.8 4.15V4.15L8.31667 3.68333V3.68333" fill="currentColor"/></symbol>
  <symbol id="i-save" viewBox="0 0 15 15"><path d="M15 3.33333V13.3333C15 13.7917 14.8368 14.184 14.5104 14.5104C14.184 14.8368 13.7917 15 13.3333 15H1.66667C1.20833 15 0.815972 14.8368 0.489583 14.5104C0.163194 14.184 0 13.7917 0 13.3333V1.66667C0 1.20833 0.163194 0.815972 0.489583 0.489583C0.815972 0.163194 1.20833 0 1.66667 0H11.6667L15 3.33333V3.33333M13.3333 4.04167L10.9583 1.66667H1.66667V1.66667V1.66667V13.3333V13.3333V13.3333H13.3333V13.3333V13.3333V4.04167V4.04167M7.5 12.5C8.19444 12.5 8.78472 12.2569 9.27083 11.7708C9.75694 11.2847 10 10.6944 10 10C10 9.30556 9.75694 8.71528 9.27083 8.22917C8.78472 7.74306 8.19444 7.5 7.5 7.5C6.80556 7.5 6.21528 7.74306 5.72917 8.22917C5.24306 8.71528 5 9.30556 5 10C5 10.6944 5.24306 11.2847 5.72917 11.7708C6.21528 12.2569 6.80556 12.5 7.5 12.5V12.5M2.5 5.83333H10V2.5H2.5V5.83333V5.83333M1.66667 4.04167V13.3333V13.3333V13.3333V13.3333V13.3333V13.3333V1.66667V1.66667V1.66667V1.66667V4.04167V4.04167" fill="currentColor"/></symbol>
  <symbol id="i-eye" viewBox="0 0 19 13"><path d="M9.16667 2.5C10.2083 2.5 11.0938 2.86458 11.8229 3.59375C12.5521 4.32292 12.9167 5.20833 12.9167 6.25C12.9167 7.29167 12.5521 8.17708 11.8229 8.90625C11.0938 9.63542 10.2083 10 9.16667 10C8.125 10 7.23958 9.63542 6.51042 8.90625C5.78125 8.17708 5.41667 7.29167 5.41667 6.25C5.41667 5.20833 5.78125 4.32292 6.51042 3.59375C7.23958 2.86458 8.125 2.5 9.16667 2.5V2.5M9.16667 4C8.54167 4 8.01042 4.21875 7.57292 4.65625C7.13542 5.09375 6.91667 5.625 6.91667 6.25C6.91667 6.875 7.13542 7.40625 7.57292 7.84375C8.01042 8.28125 8.54167 8.5 9.16667 8.5C9.79167 8.5 10.3229 8.28125 10.7604 7.84375C11.1979 7.40625 11.4167 6.875 11.4167 6.25C11.4167 5.625 11.1979 5.09375 10.7604 4.65625C10.3229 4.21875 9.79167 4 9.16667 4V4M9.16667 0C7.13889 0 5.29167 0.565972 3.625 1.69792C1.95833 2.82986 0.75 4.34722 0 6.25C0.75 8.15278 1.95833 9.67014 3.625 10.8021C5.29167 11.934 7.13889 12.5 9.16667 12.5C11.1944 12.5 13.0417 11.934 14.7083 10.8021C16.375 9.67014 17.5833 8.15278 18.3333 6.25C17.5833 4.34722 16.375 2.82986 14.7083 1.69792C13.0417 0.565972 11.1944 0 9.16667 0V0M9.16667 6.25V6.25V6.25V6.25V6.25V6.25V6.25V6.25V6.25V6.25M9.16667 1.66667C10.7361 1.66667 12.1771 2.07986 13.4896 2.90625C14.8021 3.73264 15.8056 4.84722 16.5 6.25C15.8056 7.65278 14.8021 8.76736 13.4896 9.59375C12.1771 10.4201 10.7361 10.8333 9.16667 10.8333C7.59722 10.8333 6.15625 10.4201 4.84375 9.59375C3.53125 8.76736 2.52778 7.65278 1.83333 6.25C2.52778 4.84722 3.53125 3.73264 4.84375 2.90625C6.15625 2.07986 7.59722 1.66667 9.16667 1.66667V1.66667" fill="currentColor"/></symbol>
  <symbol id="i-lock" viewBox="0 0 20 10"><path d="M5 6.66667C4.54167 6.66667 4.14931 6.50347 3.82292 6.17708C3.49653 5.85069 3.33333 5.45833 3.33333 5C3.33333 4.54167 3.49653 4.14931 3.82292 3.82292C4.14931 3.49653 4.54167 3.33333 5 3.33333C5.45833 3.33333 5.85069 3.49653 6.17708 3.82292C6.50347 4.14931 6.66667 4.54167 6.66667 5C6.66667 5.45833 6.50347 5.85069 6.17708 6.17708C5.85069 6.50347 5.45833 6.66667 5 6.66667ZM5 10C3.61111 10 2.43056 9.51389 1.45833 8.54167C0.486111 7.56944 0 6.38889 0 5C0 3.61111 0.486111 2.43056 1.45833 1.45833C2.43056 0.486111 3.61111 0 5 0C5.93056 0 6.77431 0.229167 7.53125 0.6875C8.28819 1.14583 8.88889 1.75 9.33333 2.5H16.6667L19.1667 5L15.4167 8.75L13.75 7.5L12.0833 8.75L10.3125 7.5H9.33333C8.88889 8.25 8.28819 8.85417 7.53125 9.3125C6.77431 9.77083 5.93056 10 5 10ZM5 8.33333C5.77778 8.33333 6.46181 8.09722 7.05208 7.625C7.64236 7.15278 8.03472 6.55556 8.22917 5.83333H10.8333L12.0417 6.6875L13.75 5.41667L15.2292 6.5625L16.7917 5L15.9583 4.16667H8.22917C8.03472 3.44444 7.64236 2.84722 7.05208 2.375C6.46181 1.90278 5.77778 1.66667 5 1.66667C4.08333 1.66667 3.29861 1.99306 2.64583 2.64583C1.99306 3.29861 1.66667 4.08333 1.66667 5C1.66667 5.91667 1.99306 6.70139 2.64583 7.35417C3.29861 8.00694 4.08333 8.33333 5 8.33333Z" fill="currentColor"/></symbol>
  <symbol id="i-logo" viewBox="0 0 19 19"><path d="M2.75 18.3333C2.24583 18.3333 1.81424 18.1538 1.45521 17.7948C1.09618 17.4358 0.916667 17.0042 0.916667 16.5V6.16458C0.641667 5.99653 0.420139 5.77882 0.252083 5.51146C0.0840278 5.2441 0 4.93472 0 4.58333V1.83333C0 1.32917 0.179514 0.897569 0.538542 0.538542C0.897569 0.179514 1.32917 0 1.83333 0H16.5C17.0042 0 17.4358 0.179514 17.7948 0.538542C18.1538 0.897569 18.3333 1.32917 18.3333 1.83333V4.58333C18.3333 4.93472 18.2493 5.2441 18.0812 5.51146C17.9132 5.77882 17.6917 5.99653 17.4167 6.16458V16.5C17.4167 17.0042 17.2372 17.4358 16.8781 17.7948C16.5191 18.1538 16.0875 18.3333 15.5833 18.3333H2.75V18.3333M2.75 6.41667V16.5V16.5V16.5H15.5833V16.5V16.5V6.41667H2.75V6.41667M1.83333 4.58333H16.5V4.58333V4.58333V1.83333V1.83333V1.83333H1.83333V1.83333V1.83333V4.58333V4.58333V4.58333V4.58333M6.41667 11H11.9167V9.16667H6.41667V11V11M9.16667 11.4583V11.4583V11.4583V11.4583V11.4583V11.4583V11.4583V11.4583V11.4583V11.4583" fill="currentColor"/></symbol>
  <symbol id="i-master" viewBox="0 0 15 15"><path d="M7.5 15C5.40278 15 3.62847 14.6771 2.17708 14.0312C0.725694 13.3854 0 12.5972 0 11.6667V3.33333C0 2.41667 0.732639 1.63194 2.19792 0.979167C3.66319 0.326389 5.43056 0 7.5 0C9.56944 0 11.3368 0.326389 12.8021 0.979167C14.2674 1.63194 15 2.41667 15 3.33333V11.6667C15 12.5972 14.2743 13.3854 12.8229 14.0312C11.3715 14.6771 9.59722 15 7.5 15V15M7.5 5.02083C8.73611 5.02083 9.97917 4.84375 11.2292 4.48958C12.4792 4.13542 13.1806 3.75694 13.3333 3.35417C13.1806 2.95139 12.4826 2.56944 11.2396 2.20833C9.99653 1.84722 8.75 1.66667 7.5 1.66667C6.23611 1.66667 4.99653 1.84375 3.78125 2.19792C2.56597 2.55208 1.86111 2.9375 1.66667 3.35417C1.86111 3.77083 2.56597 4.15278 3.78125 4.5C4.99653 4.84722 6.23611 5.02083 7.5 5.02083V5.02083M7.5 9.16667C8.08333 9.16667 8.64583 9.13889 9.1875 9.08333C9.72917 9.02778 10.2465 8.94792 10.7396 8.84375C11.2326 8.73958 11.6979 8.61111 12.1354 8.45833C12.5729 8.30556 12.9722 8.13194 13.3333 7.9375V5.4375C12.9722 5.63194 12.5729 5.80556 12.1354 5.95833C11.6979 6.11111 11.2326 6.23958 10.7396 6.34375C10.2465 6.44792 9.72917 6.52778 9.1875 6.58333C8.64583 6.63889 8.08333 6.66667 7.5 6.66667C6.91667 6.66667 6.34722 6.63889 5.79167 6.58333C5.23611 6.52778 4.71181 6.44792 4.21875 6.34375C3.72569 6.23958 3.26389 6.11111 2.83333 5.95833C2.40278 5.80556 2.01389 5.63194 1.66667 5.4375V7.9375C2.01389 8.13194 2.40278 8.30556 2.83333 8.45833C3.26389 8.61111 3.72569 8.73958 4.21875 8.84375C4.71181 8.94792 5.23611 9.02778 5.79167 9.08333C6.34722 9.13889 6.91667 9.16667 7.5 9.16667V9.16667M7.5 13.3333C8.13889 13.3333 8.78819 13.2847 9.44792 13.1875C10.1076 13.0903 10.7153 12.9618 11.2708 12.8021C11.8264 12.6424 12.2917 12.4618 12.6667 12.2604C13.0417 12.059 13.2639 11.8542 13.3333 11.6458V9.60417C12.9722 9.79861 12.5729 9.97222 12.1354 10.125C11.6979 10.2778 11.2326 10.4062 10.7396 10.5104C10.2465 10.6146 9.72917 10.6944 9.1875 10.75C8.64583 10.8056 8.08333 10.8333 7.5 10.8333C6.91667 10.8333 6.34722 10.8056 5.79167 10.75C5.23611 10.6944 4.71181 10.6146 4.21875 10.5104C3.72569 10.4062 3.26389 10.2778 2.83333 10.125C2.40278 9.97222 2.01389 9.79861 1.66667 9.60417V11.6667C1.73611 11.875 1.95486 12.0764 2.32292 12.2708C2.69097 12.4653 3.15278 12.6424 3.70833 12.8021C4.26389 12.9618 4.875 13.0903 5.54167 13.1875C6.20833 13.2847 6.86111 13.3333 7.5 13.3333V13.3333" fill="currentColor"/></symbol>
  <symbol id="i-chevron" viewBox="0 0 16 16"><path d="M4 6L8 10L12 6" stroke-width="2" stroke-linecap="round" stroke="currentColor"/></symbol>
  <symbol id="i-admin" viewBox="0 0 17 17"><path d="M1.66667 16.6667C1.20833 16.6667 0.815972 16.5035 0.489583 16.1771C0.163194 15.8507 0 15.4583 0 15V5.83333C0 5.375 0.163194 4.98264 0.489583 4.65625C0.815972 4.32986 1.20833 4.16667 1.66667 4.16667H5.83333V1.66667C5.83333 1.20833 5.99653 0.815972 6.32292 0.489583C6.64931 0.163194 7.04167 0 7.5 0H9.16667C9.625 0 10.0174 0.163194 10.3438 0.489583C10.6701 0.815972 10.8333 1.20833 10.8333 1.66667V4.16667H15C15.4583 4.16667 15.8507 4.32986 16.1771 4.65625C16.5035 4.98264 16.6667 5.375 16.6667 5.83333V15C16.6667 15.4583 16.5035 15.8507 16.1771 16.1771C15.8507 16.5035 15.4583 16.6667 15 16.6667H1.66667V16.6667M1.66667 15H15V15V15V5.83333V5.83333V5.83333H10.8333V5.83333C10.8333 6.29167 10.6701 6.68403 10.3438 7.01042C10.0174 7.33681 9.625 7.5 9.16667 7.5H7.5C7.04167 7.5 6.64931 7.33681 6.32292 7.01042C5.99653 6.68403 5.83333 6.29167 5.83333 5.83333V5.83333H1.66667V5.83333V5.83333V15V15V15V15M3.33333 13.3333H8.33333V12.9583C8.33333 12.7222 8.26736 12.5035 8.13542 12.3021C8.00347 12.1007 7.81944 11.9444 7.58333 11.8333C7.30556 11.7083 7.02431 11.6146 6.73958 11.5521C6.45486 11.4896 6.15278 11.4583 5.83333 11.4583C5.51389 11.4583 5.21181 11.4896 4.92708 11.5521C4.64236 11.6146 4.36111 11.7083 4.08333 11.8333C3.84722 11.9444 3.66319 12.1007 3.53125 12.3021C3.39931 12.5035 3.33333 12.7222 3.33333 12.9583V13.3333V13.3333M10 12.0833H13.3333V10.8333H10V12.0833V12.0833M5.83333 10.8333C6.18056 10.8333 6.47569 10.7118 6.71875 10.4688C6.96181 10.2257 7.08333 9.93056 7.08333 9.58333C7.08333 9.23611 6.96181 8.94097 6.71875 8.69792C6.47569 8.45486 6.18056 8.33333 5.83333 8.33333C5.48611 8.33333 5.19097 8.45486 4.94792 8.69792C4.70486 8.94097 4.58333 9.23611 4.58333 9.58333C4.58333 9.93056 4.70486 10.2257 4.94792 10.4688C5.19097 10.7118 5.48611 10.8333 5.83333 10.8333V10.8333M10 9.58333H13.3333V8.33333H10V9.58333V9.58333M7.5 5.83333H9.16667V1.66667H7.5V5.83333V5.83333M8.33333 10.4167V10.4167V10.4167V10.4167V10.4167V10.4167V10.4167V10.4167V10.4167V10.4167V10.4167V10.4167V10.4167V10.4167V10.4167V10.4167V10.4167V10.4167V10.4167V10.4167V10.4167V10.4167" fill="currentColor"/></symbol>
  <symbol id="i-users" viewBox="0 0 22 16"><path d="M0 16V13.2C0 12.6333 0.145833 12.1125 0.4375 11.6375C0.729167 11.1625 1.11667 10.8 1.6 10.55C2.63333 10.0333 3.68333 9.64583 4.75 9.3875C5.81667 9.12917 6.9 9 8 9C9.1 9 10.1833 9.12917 11.25 9.3875C12.3167 9.64583 13.3667 10.0333 14.4 10.55C14.8833 10.8 15.2708 11.1625 15.5625 11.6375C15.8542 12.1125 16 12.6333 16 13.2V16H0ZM18 16V13C18 12.2667 17.7958 11.5625 17.3875 10.8875C16.9792 10.2125 16.4 9.63333 15.65 9.15C16.5 9.25 17.3 9.42083 18.05 9.6625C18.8 9.90417 19.5 10.2 20.15 10.55C20.75 10.8833 21.2083 11.2542 21.525 11.6625C21.8417 12.0708 22 12.5167 22 13V16H18ZM8 8C6.9 8 5.95833 7.60833 5.175 6.825C4.39167 6.04167 4 5.1 4 4C4 2.9 4.39167 1.95833 5.175 1.175C5.95833 0.391667 6.9 0 8 0C9.1 0 10.0417 0.391667 10.825 1.175C11.6083 1.95833 12 2.9 12 4C12 5.1 11.6083 6.04167 10.825 6.825C10.0417 7.60833 9.1 8 8 8ZM18 4C18 5.1 17.6083 6.04167 16.825 6.825C16.0417 7.60833 15.1 8 14 8C13.8167 8 13.5833 7.97917 13.3 7.9375C13.0167 7.89583 12.7833 7.85 12.6 7.8C13.05 7.26667 13.3958 6.675 13.6375 6.025C13.8792 5.375 14 4.7 14 4C14 3.3 13.8792 2.625 13.6375 1.975C13.3958 1.325 13.05 0.733333 12.6 0.2C12.8333 0.116667 13.0667 0.0625 13.3 0.0375C13.5333 0.0125 13.7667 0 14 0C15.1 0 16.0417 0.391667 16.825 1.175C17.6083 1.95833 18 2.9 18 4ZM2 14H14V13.2C14 13.0167 13.9542 12.85 13.8625 12.7C13.7708 12.55 13.65 12.4333 13.5 12.35C12.6 11.9 11.6917 11.5625 10.775 11.3375C9.85833 11.1125 8.93333 11 8 11C7.06667 11 6.14167 11.1125 5.225 11.3375C4.30833 11.5625 3.4 11.9 2.5 12.35C2.35 12.4333 2.22917 12.55 2.1375 12.7C2.04583 12.85 2 13.0167 2 13.2V14ZM8 6C8.55 6 9.02083 5.80417 9.4125 5.4125C9.80417 5.02083 10 4.55 10 4C10 3.45 9.80417 2.97917 9.4125 2.5875C9.02083 2.19583 8.55 2 8 2C7.45 2 6.97917 2.19583 6.5875 2.5875C6.19583 2.97917 6 3.45 6 4C6 4.55 6.19583 5.02083 6.5875 5.4125C6.97917 5.80417 7.45 6 8 6Z" fill="currentColor"/></symbol>
  <symbol id="i-ukm" viewBox="0 0 19 17"><path d="M0 16.5V0H9.16667V3.66667H18.3333V16.5H0ZM1.83333 14.6667H7.33333V12.8333H1.83333V14.6667ZM1.83333 11H7.33333V9.16667H1.83333V11ZM1.83333 7.33333H7.33333V5.5H1.83333V7.33333ZM1.83333 3.66667H7.33333V1.83333H1.83333V3.66667ZM9.16667 14.6667H16.5V5.5H9.16667V14.6667ZM11 9.16667V7.33333H14.6667V9.16667H11ZM11 12.8333V11H14.6667V12.8333H11Z" fill="currentColor"/></symbol>
  <symbol id="i-kategori" viewBox="0 0 19 15"><path d="M0 14.6667V12.8333H9.16667V14.6667H0ZM2.75 11.9167C2.24583 11.9167 1.81424 11.7372 1.45521 11.3781C1.09618 11.0191 0.916667 10.5875 0.916667 10.0833V1.83333C0.916667 1.32917 1.09618 0.897569 1.45521 0.538542C1.81424 0.179514 2.24583 0 2.75 0H15.5833C16.0875 0 16.5191 0.179514 16.8781 0.538542C17.2372 0.897569 17.4167 1.32917 17.4167 1.83333H2.75V10.0833H9.16667V11.9167H2.75ZM16.5 12.8333V5.5H12.8333V12.8333H16.5ZM12.375 14.6667C11.9931 14.6667 11.6684 14.533 11.401 14.2656C11.1337 13.9983 11 13.6736 11 13.2917V5.04167C11 4.65972 11.1337 4.33507 11.401 4.06771C11.6684 3.80035 11.9931 3.66667 12.375 3.66667H16.9583C17.3403 3.66667 17.6649 3.80035 17.9323 4.06771C18.1997 4.33507 18.3333 4.65972 18.3333 5.04167V13.2917C18.3333 13.6736 18.1997 13.9983 17.9323 14.2656C17.6649 14.533 17.3403 14.6667 16.9583 14.6667H12.375ZM14.6667 7.79167C14.8653 7.79167 15.0295 7.72292 15.1594 7.58542C15.2892 7.44792 15.3542 7.2875 15.3542 7.10417C15.3542 6.90556 15.2892 6.74132 15.1594 6.61146C15.0295 6.4816 14.8653 6.41667 14.6667 6.41667C14.4833 6.41667 14.3229 6.4816 14.1854 6.61146C14.0479 6.74132 13.9792 6.90556 13.9792 7.10417C13.9792 7.2875 14.0479 7.44792 14.1854 7.58542C14.3229 7.72292 14.4833 7.79167 14.6667 7.79167Z" fill="currentColor"/></symbol>
  <symbol id="i-history" viewBox="0 0 15 15"><path d="M7.5 15C5.58333 15 3.91319 14.3646 2.48958 13.0938C1.06597 11.8229 0.25 10.2361 0.0416667 8.33333H1.75C1.94444 9.77778 2.58681 10.9722 3.67708 11.9167C4.76736 12.8611 6.04167 13.3333 7.5 13.3333C9.125 13.3333 10.5035 12.7674 11.6354 11.6354C12.7674 10.5035 13.3333 9.125 13.3333 7.5C13.3333 5.875 12.7674 4.49653 11.6354 3.36458C10.5035 2.23264 9.125 1.66667 7.5 1.66667C6.54167 1.66667 5.64583 1.88889 4.8125 2.33333C3.97917 2.77778 3.27778 3.38889 2.70833 4.16667H5V5.83333H0V0.833333H1.66667V2.79167C2.375 1.90278 3.23958 1.21528 4.26042 0.729167C5.28125 0.243056 6.36111 0 7.5 0C8.54167 0 9.51736 0.197917 10.4271 0.59375C11.3368 0.989583 12.1285 1.52431 12.8021 2.19792C13.4757 2.87153 14.0104 3.66319 14.4062 4.57292C14.8021 5.48264 15 6.45833 15 7.5C15 8.54167 14.8021 9.51736 14.4062 10.4271C14.0104 11.3368 13.4757 12.1285 12.8021 12.8021C12.1285 13.4757 11.3368 14.0104 10.4271 14.4062C9.51736 14.8021 8.54167 15 7.5 15V15M9.83333 11L6.66667 7.83333V3.33333H8.33333V7.16667L11 9.83333L9.83333 11V11" fill="currentColor"/></symbol>
  <symbol id="i-settings" viewBox="0 0 15 15"><path d="M12.9635 5.23695L13.3 6.34631L15 6.00816V8.99184L13.3 8.65369L12.9635 9.76305V9.76305L12.417 10.7854L13.8582 11.7484L11.7484 13.8582L10.7854 12.417L9.76305 12.9635V12.9635L8.65369 13.3L8.99184 15H6.00816L6.34631 13.3L5.23695 12.9635V12.9635L4.21456 12.417L3.25159 13.8582L1.14181 11.7484L2.583 10.7854L2.03652 9.76305V9.76305L1.7 8.65369L0 8.99184V6.00816L1.7 6.34631L2.03652 5.23695V5.23695L2.583 4.21456L1.14181 3.25159L3.25159 1.14181L4.21456 2.583L5.23695 2.03652V2.03652L6.34631 1.7L6.00816 0L8.99184 0L8.65369 1.7L9.76305 2.03652V2.03652L10.7854 2.583L11.7484 1.14181L13.8582 3.25159L12.417 4.21456L12.9635 5.23695V5.23695ZM11.8802 5.68566L12.15 6.57506L13.85 6.23691V8.76309L12.15 8.42494L11.8802 9.31434V9.31434L11.4421 10.134L12.8833 11.097L11.097 12.8833L10.134 11.4421L9.31434 11.8802V11.8802L8.42494 12.15L8.76309 13.85H6.23691L6.57506 12.15L5.68566 11.8802V11.8802L4.86599 11.4421L3.90301 12.8833L2.11673 11.097L3.55792 10.134L3.1198 9.31434V9.31434L2.85 8.42494L1.15 8.76309V6.23691L2.85 6.57506L3.1198 5.68566V5.68566L3.55792 4.86599L2.11673 3.90301L3.90301 2.11673L4.86599 3.55792L5.68566 3.1198V3.1198L6.57506 2.85L6.23691 1.15H8.76309L8.42494 2.85L9.31434 3.1198V3.1198L10.134 3.55792L11.097 2.11673L12.8833 3.90301L11.4421 4.86599L11.8802 5.68566V5.68566ZM10.3549 7.5C10.3549 6.74285 10.0541 6.0167 9.51869 5.48131C8.9833 4.94592 8.25715 4.64514 7.5 4.64514C6.74285 4.64514 6.0167 4.94592 5.48131 5.48131C4.94592 6.0167 4.64514 6.74285 4.64514 7.5C4.64514 8.25715 4.94592 8.9833 5.48131 9.51869C6.0167 10.0541 6.74285 10.3549 7.5 10.3549C8.25715 10.3549 8.9833 10.0541 9.51869 9.51869C10.0541 8.9833 10.3549 8.25715 10.3549 7.5ZM9.18233 7.5C9.18233 7.05382 9.00508 6.62591 8.68958 6.31042C8.37409 5.99492 7.94618 5.81767 7.5 5.81767C7.05382 5.81767 6.62591 5.99492 6.31042 6.31042C5.99492 6.62591 5.81767 7.05382 5.81767 7.5C5.81767 7.94618 5.99492 8.37409 6.31042 8.68958C6.62591 9.00508 7.05382 9.18233 7.5 9.18233C7.94618 9.18233 8.37409 9.00508 8.68958 8.68958C9.00508 8.37409 9.18233 7.94618 9.18233 7.5Z" fill-rule="evenodd" clip-rule="evenodd" fill="currentColor"/></symbol>
  <symbol id="i-logout" viewBox="0 0 14 14"><path d="M1.5 13.5C1.0875 13.5 0.734375 13.3531 0.440625 13.0594C0.146875 12.7656 0 12.4125 0 12V1.5C0 1.0875 0.146875 0.734375 0.440625 0.440625C0.734375 0.146875 1.0875 0 1.5 0H6.75V1.5H1.5V1.5V1.5V12V12V12H6.75V13.5H1.5V13.5M9.75 10.5L8.71875 9.4125L10.6313 7.5H4.5V6H10.6313L8.71875 4.0875L9.75 3L13.5 6.75L9.75 10.5V10.5" fill="currentColor"/></symbol>
</svg>

<input type="checkbox" id="nav-toggle" class="nav-toggle" hidden>

<div class="app">

  <!-- ===== SIDEBAR ===== -->
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-top">
      <div class="brand">
        <div class="brand-icon"><svg class="icon" aria-hidden="true"><use href="#i-logo"/></svg></div>
        <div class="brand-text">
          <strong>INVENTA</strong>
          <span>Admin Aplikasi</span>
        </div>
      </div>

      <p class="nav-label">Menu Utama</p>

      <nav class="nav" aria-label="Menu utama">
        <details class="nav-group" open>
          <summary class="nav-link nav-summary">
            <svg class="icon" aria-hidden="true"><use href="#i-master"/></svg><span>Master Data</span><svg class="icon chevron" aria-hidden="true"><use href="#i-chevron"/></svg>
          </summary>
          <div class="submenu">
            <a href="{{ route('manajemen_admin') }}" class="nav-link sub"><svg class="icon" aria-hidden="true"><use href="#i-admin"/></svg><span>Admin UKM</span></a>
            <a href="{{ route('manajemen_user') }}" class="nav-link sub"><svg class="icon" aria-hidden="true"><use href="#i-users"/></svg><span>User Mahasiswa</span></a>
            <a href="{{ route('ukm_masterdata') }}" class="nav-link sub"><svg class="icon" aria-hidden="true"><use href="#i-ukm"/></svg><span>UKM</span></a>
            <a href="{{ route('kategori') }}" class="nav-link sub"><svg class="icon" aria-hidden="true"><use href="#i-kategori"/></svg><span>Kategori</span></a>
          </div>
        </details>
        <a href="{{ route('riwayat_peminjaman') }}" class="nav-link"><svg class="icon" aria-hidden="true"><use href="#i-history"/></svg><span>Riwayat Peminjaman</span></a>
        <a href="{{ route('pengaturan.index') }}" class="nav-link active" aria-current="page"><svg class="icon" aria-hidden="true"><use href="#i-settings"/></svg><span>Pengaturan</span></a>
      </nav>
    </div>

    <div class="sidebar-bottom">
      <div class="user-card">
        @if($user->foto_profil && Storage::disk('public')->exists($user->foto_profil))
          <div class="user-avatar" style="overflow:hidden;padding:0;">
            <img src="{{ asset('storage/' . $user->foto_profil) }}" alt="{{ $user->nama }}" style="width:100%;height:100%;object-fit:cover;border-radius:8px;">
          </div>
        @else
          <div class="user-avatar">{{ $initials }}</div>
        @endif
        <div class="user-info">
          <strong>{{ $user->nama }}</strong>
          <span><i class="dot"></i>Aktif</span>
        </div>
        <form action="{{ route('logout') }}" method="POST" style="display:inline">
          @csrf
          <button type="submit" class="logout" aria-label="Keluar"><svg class="icon" aria-hidden="true"><use href="#i-logout"/></svg></button>
        </form>
      </div>
    </div>
  </aside>

  <label for="nav-toggle" class="overlay" aria-hidden="true"></label>

  <!-- ===== MAIN ===== -->
  <div class="main">

    <header class="topbar">
      <label for="nav-toggle" class="burger" aria-label="Buka menu">
        <span></span><span></span><span></span>
      </label>
      <strong>INVENTA</strong>
    </header>

    <main class="content">

  <!-- Foto profil -->
  <section class="avatar-section">
    <form id="form-foto" action="{{ route('pengaturan.foto') }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="avatar">
        <div class="avatar-img">
          @if($user->foto_profil && Storage::disk('public')->exists($user->foto_profil))
            <img src="{{ asset('storage/' . $user->foto_profil) }}" alt="Foto profil {{ $user->nama }}" id="preview-foto">
            <div class="avatar-initials" id="avatar-initials" style="display:none">{{ $initials }}</div>
          @else
            <div class="avatar-initials" id="avatar-initials">{{ $initials }}</div>
            <img src="" alt="Pratinjau Foto" id="preview-foto" style="display:none">
          @endif
        </div>
        <label for="foto_profil" class="avatar-edit" aria-label="Ambil atau pilih foto profil baru" style="cursor:pointer">
          <svg class="icon" aria-hidden="true"><use href="#i-camera"/></svg>
        </label>
        <input type="file" id="foto_profil" name="foto" accept=".jpg,.jpeg,.png" hidden>
      </div>
      <label for="foto_profil" class="link-btn" style="cursor:pointer">Ubah Foto Profil <svg class="icon" aria-hidden="true"><use href="#i-pencil"/></svg></label>
      <p class="hint">Format JPG/PNG maks. 2MB.</p>
      @if($errors->foto->has('foto'))
        <p class="field-error" style="text-align:center;">{{ $errors->foto->first('foto') }}</p>
      @endif
      @if($errors->foto->has('foto_profil'))
        <p class="field-error" style="text-align:center;">{{ $errors->foto->first('foto_profil') }}</p>
      @endif
    </form>
  </section>

  <div class="card">

    <!-- Informasi profil -->
    <form id="form-profil" class="form-section" action="{{ route('pengaturan.profil') }}" method="POST">
      @csrf
      @method('PUT')
      <h2>Informasi Profil</h2>
      <div class="grid">
        <div class="field">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" value="{{ old('username', $user->nama) }}" required maxlength="255">
          @if($errors->profil->has('username'))
            <span class="field-error">{{ $errors->profil->first('username') }}</span>
          @endif
        </div>
        <div class="field">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required maxlength="255">
          @if($errors->profil->has('email'))
            <span class="field-error">{{ $errors->profil->first('email') }}</span>
          @endif
        </div>
      </div>
      <button type="submit" id="btn-submit-profil" class="btn btn-green"><svg class="icon" aria-hidden="true"><use href="#i-save"/></svg><span>Update Profil</span></button>
    </form>

    <!-- Password -->
    <form id="form-password" class="form-section" action="{{ route('pengaturan.password') }}" method="POST">
      @csrf
      @method('PUT')
      <h2>Password</h2>
      <div class="grid grid-1">
        <div class="field">
          <label for="password_lama">Password Lama</label>
          <div class="input-wrap">
            <input type="password" id="password_lama" name="password_lama" placeholder="Masukkan password lama" autocomplete="off">
            <button type="button" class="toggle-pass" data-target="password_lama" aria-label="Tampilkan atau sembunyikan password"><svg class="icon" aria-hidden="true"><use href="#i-eye"/></svg></button>
          </div>
          @if($errors->password->has('password_lama'))
            <span class="field-error">{{ $errors->password->first('password_lama') }}</span>
          @endif
        </div>
        <div class="field">
          <label for="password_baru">Password Baru</label>
          <div class="input-wrap">
            <input type="password" id="password_baru" name="password_baru" placeholder="Masukkan password baru" autocomplete="off">
            <button type="button" class="toggle-pass" data-target="password_baru" aria-label="Tampilkan atau sembunyikan password"><svg class="icon" aria-hidden="true"><use href="#i-eye"/></svg></button>
          </div>
          @if($errors->password->has('password_baru'))
            <span class="field-error">{{ $errors->password->first('password_baru') }}</span>
          @endif
        </div>
        <div class="field">
          <label for="password_baru_confirmation">Konfirmasi Password</label>
          <div class="input-wrap">
            <input type="password" id="password_baru_confirmation" name="password_baru_confirmation" placeholder="Ketik ulang password" autocomplete="off">
            <button type="button" class="toggle-pass" data-target="password_baru_confirmation" aria-label="Tampilkan atau sembunyikan password"><svg class="icon" aria-hidden="true"><use href="#i-eye"/></svg></button>
          </div>
          <small class="field-error" id="passwordError" style="display: none;">Konfirmasi password tidak sesuai password baru.</small>
          @if($errors->password->has('password_baru_confirmation'))
            <span class="field-error">{{ $errors->password->first('password_baru_confirmation') }}</span>
          @endif
        </div>
      </div>
      <button type="submit" id="btn-submit-password" class="btn btn-blue"><svg class="icon" aria-hidden="true"><use href="#i-lock"/></svg><span>Update Password</span></button>
    </form>

  </div>
    </main>
  </div>
</div>

@include('partials.alerts')

<script>
  // Toggle password visibility
  document.querySelectorAll('.toggle-pass').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var input = document.getElementById(btn.dataset.target);
      if (input) {
        input.type = input.type === 'password' ? 'text' : 'password';
      }
    });
  });

  // Mobile sidebar toggle close
  document.querySelectorAll('.sidebar a').forEach(function (a) {
    a.addEventListener('click', function () {
      var toggle = document.getElementById('nav-toggle');
      if (toggle) toggle.checked = false;
    });
  });

  // Konfirmasi submit form Profil dengan cegah klik ganda
  var formProfil = document.getElementById('form-profil');
  var btnProfil = document.getElementById('btn-submit-profil');
  if (formProfil) {
    formProfil.addEventListener('submit', function (e) {
      if (formProfil.dataset.confirmed === 'true') return;
      e.preventDefault();

      if (window.Swal) {
        Swal.fire({
          title: 'Simpan Perubahan Profil?',
          text: 'Pastikan username dan email sudah benar.',
          icon: 'question',
          showCancelButton: true,
          confirmButtonColor: '#009951',
          cancelButtonColor: '#6c757d',
          confirmButtonText: 'Ya, Simpan',
          cancelButtonText: 'Batal'
        }).then(function (result) {
          if (result.isConfirmed) {
            formProfil.dataset.confirmed = 'true';
            if (btnProfil) {
              btnProfil.disabled = true;
              btnProfil.style.opacity = '0.7';
            }
            formProfil.submit();
          }
        });
      } else {
        if (confirm('Simpan perubahan profil?')) {
          formProfil.dataset.confirmed = 'true';
          if (btnProfil) btnProfil.disabled = true;
          formProfil.submit();
        }
      }
    });
  }

  // Validasi konfirmasi password realtime (seperti di form_userbiasa)
  var passBaru = document.getElementById('password_baru');
  var confirmPassBaru = document.getElementById('password_baru_confirmation');
  var passwordErrorEl = document.getElementById('passwordError');

  function checkPasswordMatch() {
    if (!confirmPassBaru || !passBaru || !passwordErrorEl) return true;
    var mismatch = confirmPassBaru.value.length > 0 && passBaru.value !== confirmPassBaru.value;
    passwordErrorEl.style.display = mismatch ? 'block' : 'none';
    return !mismatch;
  }

  if (passBaru) passBaru.addEventListener('input', checkPasswordMatch);
  if (confirmPassBaru) confirmPassBaru.addEventListener('input', checkPasswordMatch);

  // Konfirmasi submit form Password dengan cegah klik ganda
  var formPassword = document.getElementById('form-password');
  var btnPassword = document.getElementById('btn-submit-password');
  if (formPassword) {
    formPassword.addEventListener('submit', function (e) {
      if (formPassword.dataset.confirmed === 'true') return;
      e.preventDefault();

      if (!checkPasswordMatch()) {
        confirmPassBaru.focus();
        return;
      }

      if (window.Swal) {
        Swal.fire({
          title: 'Update Password?',
          text: 'Anda akan memperbarui kata sandi akun.',
          icon: 'question',
          showCancelButton: true,
          confirmButtonColor: '#1E40AF',
          cancelButtonColor: '#6c757d',
          confirmButtonText: 'Ya, Simpan',
          cancelButtonText: 'Batal'
        }).then(function (result) {
          if (result.isConfirmed) {
            formPassword.dataset.confirmed = 'true';
            if (btnPassword) {
              btnPassword.disabled = true;
              btnPassword.style.opacity = '0.7';
            }
            formPassword.submit();
          }
        });
      } else {
        if (confirm('Update password sekarang?')) {
          formPassword.dataset.confirmed = 'true';
          if (btnPassword) btnPassword.disabled = true;
          formPassword.submit();
        }
      }
    });
  }

  // Pratinjau foto profil dan popup konfirmasi sebelum upload
  var fotoInput = document.getElementById('foto_profil');
  var previewImg = document.getElementById('preview-foto');
  var initialsDiv = document.getElementById('avatar-initials');
  var formFoto = document.getElementById('form-foto');

  if (fotoInput) {
    var originalSrc = previewImg ? previewImg.src : '';
    var hadOriginalImg = previewImg && previewImg.style.display !== 'none' && originalSrc !== '' && !originalSrc.endsWith('/');

    fotoInput.addEventListener('change', function () {
      if (!this.files || !this.files[0]) return;
      var file = this.files[0];

      // Validasi tipe file JPG/PNG di sisi klien
      var validTypes = ['image/jpeg', 'image/jpg', 'image/png'];
      if (!validTypes.includes(file.type)) {
        if (window.Swal) {
          Swal.fire({
            icon: 'error',
            title: 'Format File Tidak Sesuai',
            text: 'Format foto harus berupa JPG atau PNG.',
            confirmButtonColor: '#ba1a1a',
            confirmButtonText: 'Tutup'
          });
        } else {
          alert('Format foto harus berupa JPG atau PNG.');
        }
        fotoInput.value = '';
        return;
      }

      // Validasi ukuran max 2MB di sisi klien (2048 KB = 2048 * 1024 bytes)
      if (file.size > 2048 * 1024) {
        if (window.Swal) {
          Swal.fire({
            icon: 'error',
            title: 'Ukuran File Terlalu Besar',
            text: 'Ukuran foto maksimal 2 MB.',
            confirmButtonColor: '#ba1a1a',
            confirmButtonText: 'Tutup'
          });
        } else {
          alert('Ukuran foto maksimal 2 MB.');
        }
        fotoInput.value = '';
        return;
      }

      // Pratinjau foto sementara
      var reader = new FileReader();
      reader.onload = function (e) {
        if (previewImg) {
          previewImg.src = e.target.result;
          previewImg.style.display = '';
        }
        if (initialsDiv) {
          initialsDiv.style.display = 'none';
        }

        // Popup konfirmasi "Ya, Ubah / Batal"
        if (window.Swal) {
          Swal.fire({
            title: 'Ubah Foto Profil?',
            text: 'Apakah Anda ingin memperbarui foto profil ini?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#1E40AF',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Ubah',
            cancelButtonText: 'Batal'
          }).then(function (result) {
            if (result.isConfirmed) {
              formFoto.submit();
            } else {
              // Reset pratinjau ke foto semula
              revertAvatarPreview();
            }
          });
        } else {
          if (confirm('Ubah foto profil?')) {
            formFoto.submit();
          } else {
            revertAvatarPreview();
          }
        }
      };
      reader.readAsDataURL(file);
    });

    function revertAvatarPreview() {
      fotoInput.value = '';
      if (hadOriginalImg && previewImg) {
        previewImg.src = originalSrc;
        previewImg.style.display = '';
        if (initialsDiv) initialsDiv.style.display = 'none';
      } else {
        if (previewImg) {
          previewImg.src = '';
          previewImg.style.display = 'none';
        }
        if (initialsDiv) initialsDiv.style.display = 'flex';
      }
    }
  }
</script>
</body>
</html>
