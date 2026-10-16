# Dokumentasi REST API Authentication (Laravel Sanctum & Flutter)

Dokumentasi ini berisi pedoman lengkap penggunaan REST API Authentication menggunakan **Laravel Sanctum** untuk pengintegrasian dengan aplikasi **Flutter** maupun klien lainnya.

---

## 🛠️ Informasi Umum

* **Base URL:** `http://localhost:8000/api` *(Sesuaikan dengan domain/IP server)*
* **Content-Type:** `application/json`
* **Accept:** `application/json`

---

## 🔐 Ringkasan Endpoints

| Method | Endpoint | Otentikasi | Deskripsi |
| :--- | :--- | :--- | :--- |
| `POST` | `/login` | Public | Autentikasi pengguna dan penerbitan Bearer Token. |
| `GET` | `/me` | Bearer Token | Mengambil data profil pengguna yang sedang login. |
| `POST` | `/logout` | Bearer Token | Menghapus token aktif dan keluar dari sistem. |

---

## 📖 Detail Endpoints

### 1. Login Pengguna

Mengautentikasi pengguna menggunakan kredensial email domain `@mhs.polines.ac.id` dan password. Jika berhasil, server akan mengembalikan **Bearer Token**.

* **URL:** `/login`
* **Method:** `POST`
* **Otentikasi:** Tidak Perlu
* **URL:** http://localhost:8000/api/login

#### Headers:
```http
Content-Type: application/json
Accept: application/json
```

#### Body Request (JSON):
```json
{
  "email": "nama@mhs.polines.ac.id",
  "password": "password",
  "device_name": "Flutter_Mobile_App"
}
```

#### Parameter Body:
| Field | Tipe Data | Wajib | Keterangan |
| :--- | :--- | :--- | :--- |
| `email` | String | Ya | Email terdaftar (format validasi: `@mhs.polines.ac.id`). |
| `password` | String | Ya | Kata sandi akun. |
| `device_name` | String | Ya | Nama perangkat/klien (misal: `Android_Pixel6`). |

#### Respon Sukses (`200 OK`):
```json
{
  "status": true,
  "message": "Login berhasil",
  "token": "1|abcdef1234567890qwertyuiop...",
  "user": {
    "id": 1,
    "nama": "Mahasiswa",
    "email": "mahasiswa@mhs.polines.ac.id",
    "role_id": 3
  }
}
```

#### Respon Gagal Validation (`422 Unprocessable Entity`):
```json
{
  "message": "Email harus menggunakan domain resmi @mhs.polines.ac.id.",
  "errors": {
    "email": [
      "Email harus menggunakan domain resmi @mhs.polines.ac.id."
    ]
  }
}
```

#### Respon Gagal Unauthorized (`401 Unauthorized`):
```json
{
  "status": false,
  "message": "Email atau password salah."
}
```

#### Respon Akun Non-Aktif (`403 Forbidden`):
```json
{
  "status": false,
  "message": "Akun Anda tidak aktif."
}
```

---

### 2. Get Profile User

Mendapatkan informasi detail mengenai profil pengguna yang sedang aktif/login.

* **URL:** `/me`
* **Method:** `GET`
* **Otentikasi:** Bearer Token (Wajib)
* **URL:** http://localhost:8000/api/me

#### Headers:
```http
Accept: application/json
Authorization: Bearer <YOUR_SANCTUM_TOKEN>
```

#### Respon Sukses (`200 OK`):
```json
{
  "id": 1,
  "nama": "Mahasiswa",
  "email": "mahasiswa@mhs.polines.ac.id",
  "role_id": 3,
  "aktif": true,
  "created_at": "2026-10-16T08:00:00.000000Z",
  "updated_at": "2026-10-16T08:00:00.000000Z"
}
```

#### Respon Token Tidak Valid (`401 Unauthorized`):
```json
{
  "message": "Unauthenticated."
}
```

---

### 3. Logout Pengguna

Mencabut/menghapus token akses yang sedang digunakan oleh klien sehingga sesi berakhir.

* **URL:** `/logout`
* **Method:** `POST`
* **Otentikasi:** Bearer Token (Wajib)
* **Otentikasi:** http://localhost:8000/api/logout

#### Headers:
```http
Accept: application/json
Authorization: Bearer <YOUR_SANCTUM_TOKEN>
```

#### Respon Sukses (`200 OK`):
```json
{
  "status": true,
  "message": "Berhasil logout"
}
```

---

## 📱 Panduan Integrasi Singkat (Flutter)

Contoh potongan kode permintaan login pada aplikasi Flutter:

```dart
import 'dart:convert';
import 'package:http/http.dart' as http;

Future<String?> login(String email, String password) async {
  final url = Uri.parse('http://10.0.2.2:8000/api/login'); // 10.0.2.2 untuk Android Emulator

  final response = await http.post(
    url,
    headers: {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
    },
    body: jsonEncode({
      'email': email,
      'password': password,
      'device_name': 'Flutter_Device',
    }),
  );

  if (response.statusCode == 200) {
    final data = jsonDecode(response.body);
    return data['token']; // Simpan token ini ke flutter_secure_storage
  } else {
    print('Login Failed: ${response.body}');
    return null;
  }
}
```

## CORS di Side Flutter
Pada aplikasi Flutter, pastikan setiap permintaan HTTP menggunakan header Accept dan Content-Type:
```
final response = await http.post(
  Uri.parse('http://10.0.2.2:8000/api/login'), // Gunakan 10.0.2.2 untuk Android Emulator
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  },
  body: jsonEncode({
    'email': 'mahasiswa@mhs.polines.ac.id',
    'password': 'password',
    'device_name': 'flutter_app',
  }),
);
```