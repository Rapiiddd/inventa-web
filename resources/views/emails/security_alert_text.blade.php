Halo {{ $user->nama }},

Kami menginformasikan bahwa data akun INVENTA Anda pada bagian {{ $changeType === 'email' ? 'alamat email' : 'kata sandi' }} telah berhasil diperbarui.

Rincian Aktivitas:
- Aktivitas: {{ $changeType === 'email' ? 'Pembaruan Alamat Email Akun' : 'Pembaruan Kata Sandi' }}
- Waktu: {{ $time }}
@if($location)- Perkiraan Lokasi: {{ $location }}
@endif
@if($ipAddress)- Alamat IP: {{ $ipAddress }}
@endif
@if($device)- Perangkat: {{ $device }}
@endif

@if($changeType === 'email')
Pemberitahuan: Email ini dikirimkan ke alamat email lama Anda sebagai langkah verifikasi bahwa alamat email akun Anda telah diperbarui. Demi menjaga privasi dan keamanan akun, alamat email baru tidak dicantumkan di sini.
@endif

Jika Anda yang melakukan pembaruan ini, Anda dapat mengabaikan email ini.
Namun jika Anda merasa tidak melakukan pembaruan tersebut, silakan hubungi Administrator sistem INVENTA.

---
INVENTA - Sistem Inventaris Kampus
(Email ini dikirim secara otomatis oleh sistem, mohon tidak membalas email ini)
