Halo {{ $oldAdmin->nama }},

Kami menginformasikan bahwa peran Anda sebagai Admin UKM untuk {{ $ukm->nama_ukm }} telah diganti oleh Administrator pada {{ now()->translatedFormat('d F Y, H:i') }} WIB.

@if($newAdmin)
Admin UKM Baru: {{ $newAdmin->nama }}
Email Admin UKM Baru: {{ $newAdmin->email }}
@else
Status Admin UKM: Belum ada Admin UKM baru yang ditugaskan.
@endif

Jika Anda memerlukan informasi lebih lanjut atau merasa ini adalah kekeliruan, silakan hubungi Administrator sistem.

---
INVENTA - Sistem Inventaris Kampus
(Email ini dikirim secara otomatis oleh sistem, mohon tidak membalas email ini)
