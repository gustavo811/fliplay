# FlipPlay REST API - Demo Praktikum Pemrograman Web (Modul 4 & Modul 5)
**Informatics Laboratory - Universitas Muhammadiyah Malang (UMM)**

Proyek ini adalah kelanjutan dari API **FlipPlay** (Modul 4) yang kini dilengkapi dengan **4 fitur utama Modul 5**:
1. **Autentikasi JWT** (`php-open-source-saver/jwt-auth`) lengkap dengan `/api/register`, `/api/login`, `/api/logout`, `/api/refresh`, dan `/api/me`.
2. **Otorisasi Role (RBAC)** dengan dua role pengguna (`user` dan `creator`) melalui `RoleMiddleware`.
3. **Creator Studio** (CRUD konten khusus role `creator` dengan validasi kepemilikan).
4. **File Upload & Penyimpanan Aset Publik** (unggah gambar thumbnail dengan validasi tipe & ukuran file, disimpan ke `storage/app/public`, dan dapat diakses via URL publik `/storage/thumbnails/...`), serta **Konfigurasi CORS**.

---

## 🎯 Pemenuhan Ketentuan Demo (Modul 5)

| No | Ketentuan Pengerjaan | Status | Implementasi pada Proyek |
|---|---|:---:|---|
| 1 | **Melanjutkan API FlipPlay Modul 4** | ✅ | Mempertahankan dan memperluas `Media`, `User`, relasi `belongsToMany` (`media_user`), CRUD, Form Request, dan API Resource. |
| 2 | **Autentikasi JWT** | ✅ | Menggunakan `php-open-source-saver/jwt-auth` dengan `JWTSubject` pada model `User` dan guard `api` (`driver: jwt`). |
| 3 | **Endpoint `register`, `login`, `logout`, `/api/me`** | ✅ | Dikelola di `AuthController` (`POST /api/register`, `POST /api/login`, `POST /api/logout`, `GET /api/me`). |
| 4 | **Middleware Authentication & Authorization** | ✅ | `auth:api` (401 JSON jika tidak ada/invalid token) dan `RoleMiddleware` alias `'role'` (403 JSON jika role tidak sesuai). |
| 5 | **Public Route & Protected Route** | ✅ | Public: `register`, `login`, `GET /api/media`, `GET /api/media/{media}`. Protected: `me`, `logout`, koleksi pribadi, dan Creator Studio. |
| 6 | **Minimal Dua Role (`user` & `creator`)** | ✅ | Kolom `role` (`enum: user, creator`) pada tabel `users`. Hanya `creator` yang bisa mengakses Creator Studio dan mengubah katalog media. |
| 7 | **Fitur Creator Studio (CRUD Konten)** | ✅ | `CreatorStudioController` pada `/api/creator/media` (`index`, `store`, `show`, `update`, `destroy`) khusus role `creator` + cek kepemilikan `creator_id`. |
| 8 | **File Upload pada Resource** | ✅ | Upload `thumbnail` via `POST /api/creator/media/{media}/thumbnail` atau langsung saat `POST /api/creator/media`. |
| 9 | **Validasi Tipe & Ukuran File** | ✅ | `UploadMediaThumbnailRequest` & `StoreMediaRequest`: `image`, `mimes:jpg,jpeg,png,webp`, `max:2048` (maks. 2 MB). |
| 10 | **Akses File via URL Publik** | ✅ | Disimpan di disk `public` (`storage/app/public/thumbnails`), terhubung via `php artisan storage:link`, dan diakses lewat `thumbnail_url` (`http://.../storage/thumbnails/...`). |
| 11 | **Konfigurasi CORS** | ✅ | `config/cors.php` dikonfigurasi untuk `api/*` dan `storage/*` agar mendukung akses lintas origin. |
| 12 | **Pengujian Postman (Bearer Token)** | ✅ | Tersedia koleksi siap impor: `flipplay_postman_collection.json`. |

---

## 🌐 Daftar Endpoint API (`php artisan route:list --path=api`)

### 1. Public Routes
| Metode | URL Endpoint | Aksi | Keterangan |
|---|---|---|---|
| **POST** | `/api/register` | `AuthController@register` | Registrasi akun baru (`user` / `creator`) dan mengembalikan JWT |
| **POST** | `/api/login` | `AuthController@login` | Login dan mendapatkan Bearer Token JWT |
| **GET** | `/api/media` | `MediaController@index` | Melihat daftar katalog media publik (+ filter `?title=`, `?genre=`, `?type=`) |
| **GET** | `/api/media/{media}` | `MediaController@show` | Melihat detail media, creator, pengguna pengoleksi, dan `thumbnail_url` |

### 2. Protected Routes (`Authorization: Bearer <token>`)
| Metode | URL Endpoint | Role | Keterangan |
|---|---|---|---|
| **GET** | `/api/me` | Semua | Menampilkan profil user yang sedang login via JWT |
| **POST** | `/api/logout` | Semua | Logout & menonaktifkan (blacklist) token JWT |
| **GET** | `/api/my-collection` | `user`, `creator` | Menampilkan koleksi media pribadi milik user yang login |
| **POST** | `/api/my-collection` | `user`, `creator` | Menambahkan media ke koleksi pribadi (`attach`) |
| **DELETE** | `/api/my-collection/{media}` | `user`, `creator` | Menghapus media dari koleksi pribadi (`detach`) |
| **GET/POST/DELETE** | `/api/users/{user}/media` | `user`, `creator` | Custom action koleksi relasi many-to-many (Modul 4) |

### 3. Creator Studio Routes (`auth:api` + `role:creator`)
| Metode | URL Endpoint | Aksi | Keterangan |
|---|---|---|---|
| **GET** | `/api/creator/media` | `CreatorStudioController@index` | Daftar konten milik creator yang sedang login |
| **POST** | `/api/creator/media` | `CreatorStudioController@store` | Tambah konten baru (mendukung form-data + file `thumbnail`) |
| **GET** | `/api/creator/media/{media}` | `CreatorStudioController@show` | Detail konten milik creator |
| **PUT/PATCH** | `/api/creator/media/{media}` | `CreatorStudioController@update` | Perbarui konten milik creator |
| **DELETE** | `/api/creator/media/{media}` | `CreatorStudioController@destroy` | Hapus konten & file thumbnail fisiknya |
| **POST** | `/api/creator/media/{media}/thumbnail` | `CreatorStudioController@uploadThumbnail` | Upload / ganti file thumbnail gambar (`jpg, jpeg, png, webp`, maks 2MB) |

---

## 👤 Akun Bawaan (Database Seeder)

| Role | Email | Password | Keterangan |
|---|---|---|---|
| `creator` | `creator@flipplay.id` | `password123` | Dapat mengakses Creator Studio & mengelola konten |
| `user` | `ahmad.fadillah@flipplay.id` | `password123` | Pengguna biasa (ditolak `403` jika akses Creator Studio) |
| `user` | `rian.pratama@flipplay.id` | `password123` | Pengguna biasa |

---

## 🚀 Cara Menjalankan & Menguji

1. **Migrasi & Seeding Database:**
   ```bash
   php artisan migrate:fresh --seed
   ```
2. **Pastikan Symbolic Link Storage Aktif:**
   ```bash
   php artisan storage:link
   ```
3. **Jalankan Server API:**
   ```bash
   php artisan serve
   ```
4. **Jalankan Automated Test:**
   ```bash
   php artisan test --filter=FlipPlayApiTest
   ```
5. **Pengujian Postman:**
   Import berkas [`flipplay_postman_collection.json`](file:///Users/llauerwinrahman/Desktop/SEMESTER%205/Pem.Web/Demo%20modul%203/flipplay_postman_collection.json) ke Postman, jalankan request **Login** terlebih dahulu agar token JWT otomatis tersimpan ke variabel `{{jwt_token}}`, `{{user_token}}`, dan `{{creator_token}}`.
