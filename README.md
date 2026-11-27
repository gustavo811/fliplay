# FlipPlay REST API - Demo Praktikum Pemrograman Web (Modul 4)
**Informatics Laboratory - Universitas Muhammadiyah Malang (UMM)**

Proyek ini merupakan kelanjutan dari prototipe engine backend **FlipPlay** (yang pada Modul 3 berupa simulasi OOP CLI), kini telah ditransformasikan menjadi **RESTful API** berbasis **Laravel 12** yang terhubung ke database relasional dengan relasi many-to-many, Controller CRUD, Form Request Validation, API Resource, dan Custom Action.

---

## 🎯 Pemenuhan Ketentuan Demo

| No | Ketentuan Demo | Status | Implementasi pada Proyek |
|---|---|:---:|---|
| 1 | **Proyek Laravel** | ✅ | Menggunakan kerangka kerja Laravel 12 modern. |
| 2 | **Minimal Dua Entitas Relasi Eloquent** | ✅ | Entitas `Media` dan `User` terhubung via relasi Many-to-Many (`belongsToMany`) untuk koleksi media pengguna. |
| 3 | **Migration & Pivot Table** | ✅ | `create_media_table`, `create_users_table`, dan pivot `create_media_user_table` dengan foreign key & unique constraint. |
| 4 | **Controller CRUD Standar Media** | ✅ | `MediaController` menerapkan method `index`, `show`, `store`, `update`, dan `destroy`. |
| 5 | **Form Request Validation** | ✅ | `StoreMediaRequest` (validasi wajib, tipe, angka, unique judul, bedakan POST & PATCH) dan `AddMediaToUserRequest`. |
| 6 | **API Resource JSON Konsisten** | ✅ | `MediaResource` dan `UserResource` menggunakan fitur relasi kondisional `whenLoaded()`. |
| 7 | **Routing di `routes/api.php`** | ✅ | Seluruh endpoint terdaftar di `routes/api.php` dan dapat diverifikasi via `php artisan route:list`. |
| 8 | **Custom Action Antartabel** | ✅ | Menambahkan media ke koleksi pengguna (`POST /api/users/{user}/media`), menampilkan koleksi pengguna (`GET /api/users/{user}/media`), dan menghapus media dari koleksi (`DELETE /api/users/{user}/media/{media}`). |

---

## 🌐 Daftar Endpoint API

Verifikasi dapat dijalankan dengan perintah: `php artisan route:list --path=api`

| Metode | URL Endpoint | Controller & Action | Deskripsi |
|---|---|---|---|
| **GET** | `/api/media` | `MediaController@index` | Menampilkan seluruh media (mendukung query filter `?title=...` atau `?genre=...`) |
| **POST** | `/api/media` | `MediaController@store` | Menambahkan media baru (Film/Musik) ke katalog sistem |
| **GET** | `/api/media/{media}` | `MediaController@show` | Menampilkan detail media beserta pengguna yang mengoleksinya (`saved_by_users`) |
| **PUT/PATCH** | `/api/media/{media}` | `MediaController@update` | Memperbarui data media |
| **DELETE** | `/api/media/{media}` | `MediaController@destroy` | Menghapus media dari katalog sistem |
| **GET** | `/api/users` | `UserController@index` | Menampilkan daftar seluruh pengguna |
| **GET** | `/api/users/{user}` | `UserController@show` | Menampilkan detail satu pengguna beserta koleksi medianya |
| **GET** | `/api/users/{user}/media` | `UserController@getCollection` | **[Custom Action]** Menampilkan daftar media milik koleksi pengguna tertentu |
| **POST** | `/api/users/{user}/media` | `UserController@addMedia` | **[Custom Action]** Menambahkan media ke koleksi pengguna (menolak jika sudah ada) |
| **DELETE** | `/api/users/{user}/media/{media}` | `UserController@removeMedia` | **[Custom Action]** Menghapus media dari koleksi pengguna |

---

## 🚀 Panduan Menjalankan Proyek

### 1. Migrasi dan Seeding Database
Jalankan migrasi tabel beserta data awal FlipPlay:
```bash
php artisan migrate:fresh --seed
```

### 2. Menjalankan Server Lokal API
Jalankan server pengembangan Laravel:
```bash
php artisan serve
```
Server akan aktif di: `http://127.0.0.1:8000`

### 3. Menjalankan Automated Feature Test
Semua 14 skenario pengujian (Happy Path dan Negative Path/Error Validation) dapat diuji otomatis:
```bash
php artisan test --filter=FlipPlayApiTest
```

---

## 📮 Pengujian dengan Postman

Telah disediakan file koleksi Postman yang siap diimpor:
📁 **[`flipplay_postman_collection.json`](file:///Users/llauerwinrahman/Desktop/SEMESTER%205/Pem.Web/Demo%20modul%203/flipplay_postman_collection.json)**

### Cara Menggunakan di Postman:
1. Buka aplikasi **Postman**.
2. Klik tombol **Import** (di kiri atas).
3. Pilih atau drag-and-drop file `flipplay_postman_collection.json`.
4. Jalankan `php artisan serve` di terminal.
5. Koleksi sudah mencakup:
   - **Happy Path**: Tambah film/musik, cari judul, lihat detail media dengan user, update, hapus, tambah ke koleksi, hapus dari koleksi.
   - **Negative Path**: Validasi judul kosong (422), validasi judul duplikat (422), tambah media duplikat ke koleksi user (422), dan hapus media yang tidak ada di koleksi (404).

---

## 📦 Arsip Modul 3
File simulasi CLI Modul 3 sebelumnya tersimpan dengan aman pada direktori:
📂 `modul3-simulasi-cli/`
