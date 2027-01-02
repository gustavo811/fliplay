# Dokumentasi Endpoint API — FlipPlay (Modul 4, 5 & 6)

Base URL Lokal: `http://127.0.0.1:8000/api`  
Header Umum: `Accept: application/json`  
Header Protected Route: `Authorization: Bearer <JWT_TOKEN>`

---

## 📋 Ringkasan Seluruh Endpoint API

| Method | Endpoint | Auth | Role | Deskripsi |
|---|---|---|---|---|
| `GET` | `/api/health` | Public (Tidak perlu) | Semua | Healthcheck status backend API (digunakan oleh Railway / Render). |
| `POST` | `/api/register` | Public (Tidak perlu) | Semua | Mendaftarkan akun baru (`user` atau `creator`) dan mengembalikan JWT token (`201 Created`). |
| `POST` | `/api/login` | Public (Tidak perlu) | Semua | Autentikasi email & password untuk mendapatkan JWT access token (`200 OK` / `401`). |
| `GET` | `/api/me` | Protected (`Bearer JWT`) | `user`, `creator` | Mengambil profil pengguna yang sedang login beserta relasi koleksi & konten miliknya. |
| `POST` | `/api/logout` | Protected (`Bearer JWT`) | `user`, `creator` | Menambahkan token JWT aktif ke blacklist sehingga tidak dapat digunakan lagi. |
| `POST` | `/api/refresh` | Protected (`Bearer JWT`) | `user`, `creator` | Memperbarui token JWT yang masih berada dalam periode refresh. |
| `GET` | `/api/media` | Public (Tidak perlu) | Semua | Menampilkan katalog media publik dengan pagination & filter (`?title=`, `?genre=`, `?type=`). |
| `GET` | `/api/media/{media}` | Public (Tidak perlu) | Semua | Menampilkan detail satu media beserta `creator`, `saved_by_users`, dan `thumbnail_url`. |
| `POST` | `/api/media` | Protected (`Bearer JWT`) | `creator` | Menambahkan media baru ke katalog global (`201 Created`). |
| `PUT/PATCH` | `/api/media/{media}` | Protected (`Bearer JWT`) | `creator` | Memperbarui data media pada katalog global. |
| `DELETE` | `/api/media/{media}` | Protected (`Bearer JWT`) | `creator` | Menghapus media beserta file thumbnail fisiknya dari sistem. |
| `POST` | `/api/media/{media}/thumbnail` | Protected (`Bearer JWT`) | `creator` | Mengunggah/mengganti file gambar thumbnail (`multipart/form-data`, maks 2 MB). |
| `GET` | `/api/creator/media` | Protected (`Bearer JWT`) | `creator` | **[Creator Studio]** Menampilkan daftar konten milik creator yang sedang login. |
| `POST` | `/api/creator/media` | Protected (`Bearer JWT`) | `creator` | **[Creator Studio]** Membuat konten baru + upload thumbnail opsional via `FormData`. |
| `GET` | `/api/creator/media/{media}` | Protected (`Bearer JWT`) | `creator` | **[Creator Studio]** Menampilkan detail satu konten milik creator (cek kepemilikan `creator_id`). |
| `PUT/PATCH` | `/api/creator/media/{media}` | Protected (`Bearer JWT`) | `creator` | **[Creator Studio]** Memperbarui konten milik creator (mendukung `_method=PATCH` `FormData`). |
| `DELETE` | `/api/creator/media/{media}` | Protected (`Bearer JWT`) | `creator` | **[Creator Studio]** Menghapus konten milik creator beserta file thumbnail fisiknya. |
| `POST` | `/api/creator/media/{media}/thumbnail` | Protected (`Bearer JWT`) | `creator` | **[Creator Studio]** Mengunggah file cover/thumbnail (`jpg, jpeg, png, webp`, maks 2 MB) dan mengembalikan `thumbnail_url`. |
| `GET` | `/api/my-collection` | Protected (`Bearer JWT`) | `user`, `creator` | Menampilkan daftar koleksi media pribadi milik pengguna yang sedang login. |
| `POST` | `/api/my-collection` | Protected (`Bearer JWT`) | `user`, `creator` | Menambahkan media (`media_id`) ke koleksi pribadi pengguna (`attach` relasi `media_user`). |
| `DELETE` | `/api/my-collection/{media}` | Protected (`Bearer JWT`) | `user`, `creator` | Menghapus media dari koleksi pribadi pengguna (`detach` relasi `media_user`). |
| `GET` | `/api/check-in` | Protected (`Bearer JWT`) | `user`, `creator` | **[Check-in D2]** Melihat status check-in hari ini (WIB) dan jumlah daily streak milik pengguna yang login. |
| `POST` | `/api/check-in` | Protected (`Bearer JWT`) | `user`, `creator` | **[Check-in D2]** Mencatat check-in hari ini (WIB). Menolak check-in kedua pada hari yang sama (`422`). |
| `GET` | `/api/users` | Protected (`Bearer JWT`) | `user`, `creator` | Menampilkan daftar seluruh pengguna FlipPlay. |
| `GET` | `/api/users/{user}` | Protected (`Bearer JWT`) | `user`, `creator` | Menampilkan detail profil satu pengguna beserta koleksi medianya. |
| `GET` | `/api/users/{user}/media` | Protected (`Bearer JWT`) | `user`, `creator` | Menampilkan koleksi media milik user tertentu. |
| `POST` | `/api/users/{user}/media` | Protected (`Bearer JWT`) | `user`, `creator` (pemilik) | Menambahkan media ke koleksi user tertentu (`attach`). |
| `DELETE` | `/api/users/{user}/media/{media}` | Protected (`Bearer JWT`) | `user`, `creator` (pemilik) | Menghapus media dari koleksi user tertentu (`detach`). |

---

## 📦 Contoh Payload & Response Utama

### 1. Register (`POST /api/register`)
**Request Body (JSON):**
```json
{
  "name": "Budi Santoso",
  "email": "budi@flipplay.id",
  "password": "password123",
  "role": "user"
}
```
**Response (`201 Created`):**
```json
{
  "message": "Registrasi berhasil.",
  "access_token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
  "token_type": "bearer",
  "expires_in": 3600,
  "user": {
    "id": 4,
    "name": "Budi Santoso",
    "email": "budi@flipplay.id",
    "role": "user"
  }
}
```

### 2. Creator Studio — Tambah Konten + Upload Cover (`POST /api/creator/media`)
**Request Body (`multipart/form-data`):**
- `title`: `"Dune: Part Two"`
- `type`: `"movie"` (`movie` | `music`)
- `genre`: `"Sci-Fi / Adventure"`
- `duration`: `166`
- `release_year`: `2024`
- `director`: `"Denis Villeneuve"`
- `resolution`: `"4K UHD"`
- `thumbnail`: `<File gambar .jpg/.jpeg/.png/.webp, maks 2MB>`

**Response (`201 Created`):**
```json
{
  "data": {
    "id": 7,
    "creator_id": 3,
    "title": "Dune: Part Two",
    "type": "movie",
    "genre": "Sci-Fi / Adventure",
    "duration": 166,
    "duration_formatted": "2 jam 46 mnt",
    "release_year": 2024,
    "director": "Denis Villeneuve",
    "resolution": "4K UHD",
    "thumbnail_path": "thumbnails/abcdef12345.jpg",
    "thumbnail_url": "http://127.0.0.1:8000/storage/thumbnails/abcdef12345.jpg"
  }
}
```

### 3. Contoh Error Response
- **401 Unauthenticated** (Tanpa token / token sudah logout):
  ```json
  { "message": "Unauthenticated. Token JWT tidak ditemukan, tidak valid, atau sudah kedaluwarsa." }
  ```
- **403 Forbidden** (Role `user` mengakses `/api/creator/media`):
  ```json
  { "message": "Forbidden. Akses ditolak karena role Anda (user) tidak memiliki izin. Role yang dibutuhkan: creator." }
  ```
- **422 Unprocessable Content** (Validasi input / file gagal):
  ```json
  {
    "message": "Judul media wajib diisi.",
    "errors": {
      "title": ["Judul media wajib diisi."]
    }
  }
  ```
