# FlipPlay — Full-Stack Web App & JWT REST API (Modul 4, 5 & 6)
**Informatics Laboratory - Universitas Muhammadiyah Malang (UMM)**

Proyek ini adalah kelanjutan langsung dari API **FlipPlay** (Modul 4 & Modul 5) yang kini terintegrasi penuh dengan **Frontend Web Client** berbasis **Tailwind CSS + Vite + Fetch API (JWT)**.

---

## ✨ Fitur Utama (Backend Modul 5 + Frontend Modul 6)

### Backend REST API (Laravel + JWT)
1. **Autentikasi JWT** (`php-open-source-saver/jwt-auth`) dengan endpoint `/api/register`, `/api/login`, `/api/logout`, `/api/refresh`, dan `/api/me`.
2. **Role-Based Authorization** (`user` dan `creator`) menggunakan `RoleMiddleware`.
3. **Creator Studio API** (`/api/creator/media`) khusus role `creator` lengkap dengan CRUD dan validasi kepemilikan (`creator_id`).
4. **File Upload & Public Asset URL** (unggah gambar `jpg`, `jpeg`, `png`, `webp` maks. 2 MB via `FormData` ke disk `public`, diakses melalui `thumbnail_url` pada `/storage/thumbnails/...`).
5. **Konfigurasi CORS** pada `config/cors.php` agar mendukung request lintas origin antara client dan API (`api/*` & `storage/*`).

### Frontend Client (`resources/views/` & `resources/js/`)
1. **Halaman Register & Login** (`/register`, `/login`) dengan form validasi, tombol isi cepat akun demo, dan penyimpanan JWT token di `localStorage`.
2. **Pelampiran & Penghapusan Token Otomatis** melalui service terpusat [`resources/js/api.js`](resources/js/api.js) (melampirkan `Authorization: Bearer <token>` ke seluruh protected route dan menghapus token + memanggil `/api/logout` saat keluar).
3. **Tampilan Berbasis Role**:
   - Menu **Creator Studio** **hanya muncul** apabila pengguna login dengan role `creator`.
   - Pengguna `user` atau tamu (belum login) tidak melihat menu Creator Studio dan akan menerima pesan penolakan dari API (`403` / `401`) apabila mengakses `/creator-studio` secara langsung.
4. **Creator Studio & Upload `FormData`** (`/creator-studio`): formulir publikasi konten baru, edit konten, dan upload/ganti cover menggunakan `FormData`, lengkap dengan preview gambar sebelum upload dan tampilan gambar melalui `thumbnail_url` dari API.
5. **Loading State & Error Handling**: skeleton loading, spinner pada tombol saat mengirim data, serta pesan error detail termasuk validasi `422`, `401`, dan `403`.
6. **Konfigurasi Terpusat Base URL API**: mengambil nilai `VITE_API_BASE_URL` dari environment variable melalui [`resources/js/config.js`](resources/js/config.js).

---

## ⚙️ Persyaratan & Cara Menjalankan Ulang Project

### Prasyarat
- PHP `^8.3` (dengan ekstensi `pdo_sqlite` / `sqlite3`)
- Composer
- Node.js & NPM

### Langkah Instalasi dari Awal
1. **Clone / masuk ke direktori proyek:**
   ```bash
   cd "Demo modul 3"
   ```
2. **Install dependency PHP & Node:**
   ```bash
   composer install
   npm install
   ```
3. **Siapkan file environment (`.env`) dari `.env.example`:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   php artisan jwt:secret
   ```
   Pastikan pada file `.env` variabel berikut sudah terisi sesuai host Anda:
   ```env
   APP_URL=http://127.0.0.1:8000
   VITE_API_BASE_URL=http://127.0.0.1:8000/api
   AUTH_GUARD=api
   CORS_ALLOWED_ORIGINS=*
   ```
4. **Migrasi database, seeding data awal, dan tautkan storage publik:**
   ```bash
   touch database/database.sqlite
   php artisan migrate:fresh --seed
   php artisan storage:link
   ```
5. **Build aset frontend (Vite):**
   ```bash
   npm run build
   ```
6. **Jalankan server aplikasi:**
   ```bash
   php artisan serve
   ```
   Buka browser di **`http://127.0.0.1:8000`**.

> Untuk mode pengembangan frontend live-reload, jalankan `npm run dev` pada terminal terpisah bersamaan dengan `php artisan serve`.

---

## 👤 Akun Bawaan (Database Seeder)

| Role | Email | Password | Hak Akses |
|---|---|---|---|
| `creator` | `creator@flipplay.id` | `password123` | Akses penuh Creator Studio (`/creator-studio`), CRUD konten, upload thumbnail, dan koleksi pribadi. |
| `user` | `ahmad.fadillah@flipplay.id` | `password123` | Jelajah katalog, kelola koleksi pribadi (`/my-collection`), ditolak (`403`) di Creator Studio. |
| `user` | `rian.pratama@flipplay.id` | `password123` | Jelajah katalog & kelola koleksi pribadi. |

---

## 🌐 Dokumentasi Endpoint API

Dokumentasi lengkap beserta contoh payload/response tersedia di [`API_DOCUMENTATION.md`](API_DOCUMENTATION.md).  
Verifikasi seluruh route di terminal menggunakan: `php artisan route:list --path=api`.

| Method | Endpoint | Auth | Role | Deskripsi |
|---|---|---|---|---|
| `POST` | `/api/register` | Public | Semua | Registrasi akun baru (`user` atau `creator`) dan mengembalikan token JWT (`201 Created`). |
| `POST` | `/api/login` | Public | Semua | Login email & password untuk mendapatkan Bearer Token JWT (`200 OK`). |
| `GET` | `/api/me` | Protected (`JWT`) | `user`, `creator` | Mengambil profil pengguna yang sedang terautentikasi. |
| `POST` | `/api/logout` | Protected (`JWT`) | `user`, `creator` | Menonaktifkan (blacklist) token JWT yang sedang aktif. |
| `POST` | `/api/refresh` | Protected (`JWT`) | `user`, `creator` | Memperbarui token JWT yang masih dalam periode refresh. |
| `GET` | `/api/media` | Public | Semua | Menampilkan daftar katalog media publik (+ filter `?title=`, `?genre=`, `?type=`). |
| `GET` | `/api/media/{media}` | Public | Semua | Menampilkan detail media beserta `creator`, `saved_by_users`, dan `thumbnail_url`. |
| `POST` | `/api/media` | Protected (`JWT`) | `creator` | Menambahkan media baru ke katalog global (`201 Created`). |
| `PUT/PATCH` | `/api/media/{media}` | Protected (`JWT`) | `creator` | Memperbarui data media di katalog global. |
| `DELETE` | `/api/media/{media}` | Protected (`JWT`) | `creator` | Menghapus media beserta file gambarnya dari katalog. |
| `POST` | `/api/media/{media}/thumbnail` | Protected (`JWT`) | `creator` | Mengunggah/mengganti thumbnail media via `FormData`. |
| `GET` | `/api/creator/media` | Protected (`JWT`) | `creator` | **[Creator Studio]** Menampilkan seluruh konten milik creator yang sedang login. |
| `POST` | `/api/creator/media` | Protected (`JWT`) | `creator` | **[Creator Studio]** Menambah konten baru beserta file cover (`FormData`). |
| `GET` | `/api/creator/media/{media}` | Protected (`JWT`) | `creator` | **[Creator Studio]** Menampilkan detail konten milik creator (validasi kepemilikan). |
| `PUT/PATCH` | `/api/creator/media/{media}` | Protected (`JWT`) | `creator` | **[Creator Studio]** Mengubah konten milik creator (mendukung `FormData` + `_method=PATCH`). |
| `DELETE` | `/api/creator/media/{media}` | Protected (`JWT`) | `creator` | **[Creator Studio]** Menghapus konten milik creator beserta file cover fisiknya. |
| `POST` | `/api/creator/media/{media}/thumbnail` | Protected (`JWT`) | `creator` | **[Creator Studio]** Mengunggah file cover (`jpg, jpeg, png, webp`, maks 2 MB) dan mengembalikan URL publik. |
| `GET` | `/api/my-collection` | Protected (`JWT`) | `user`, `creator` | Menampilkan koleksi media pribadi milik pengguna yang login. |
| `POST` | `/api/my-collection` | Protected (`JWT`) | `user`, `creator` | Menambahkan media ke koleksi pribadi (`attach` tabel pivot `media_user`). |
| `DELETE` | `/api/my-collection/{media}` | Protected (`JWT`) | `user`, `creator` | Menghapus media dari koleksi pribadi (`detach` tabel pivot `media_user`). |
| `GET` | `/api/check-in` | Protected (`JWT`) | `user`, `creator` | **[Check-in D2]** Melihat status check-in hari ini (WIB) & jumlah daily streak milik pengguna yang login. |
| `POST` | `/api/check-in` | Protected (`JWT`) | `user`, `creator` | **[Check-in D2]** Melakukan check-in hari ini (tanggal WIB ditentukan backend; menolak duplikasi di hari sama). |
| `GET` | `/api/users` | Protected (`JWT`) | `user`, `creator` | Menampilkan daftar pengguna. |
| `GET` | `/api/users/{user}` | Protected (`JWT`) | `user`, `creator` | Menampilkan profil detail satu pengguna beserta koleksinya. |
| `GET` | `/api/users/{user}/media` | Protected (`JWT`) | `user`, `creator` | Menampilkan koleksi media milik pengguna tertentu. |
| `POST` | `/api/users/{user}/media` | Protected (`JWT`) | `user`, `creator` | Menambahkan media ke koleksi pengguna tertentu (`attach`). |
| `DELETE` | `/api/users/{user}/media/{media}` | Protected (`JWT`) | `user`, `creator` | Menghapus media dari koleksi pengguna tertentu (`detach`). |

---

## 📮 Pengujian (Automated Test & Postman)

1. **Automated Feature Test:**
   ```bash
   php artisan test
   ```
2. **Postman Collection:**
   Import berkas [`flipplay_postman_collection.json`](flipplay_postman_collection.json) ke Postman. Jalankan request **Login** agar token JWT otomatis tersimpan ke variabel koleksi `{{jwt_token}}`, `{{user_token}}`, dan `{{creator_token}}`.

---

## 📂 Halaman Frontend yang Tersedia

| URL | Halaman | Keterangan |
|---|---|---|
| `/` | Beranda Katalog | Menampilkan seluruh konten FlipPlay, filter pencarian, detail modal + URL gambar, dan simpan ke koleksi. |
| `/register` | Halaman Registrasi | Pendaftaran pengguna baru dengan pilihan role `user` / `creator`. |
| `/login` | Halaman Login | Masuk dengan email & password untuk menyimpan token JWT. |
| `/my-collection` | Koleksi Saya | Halaman protected untuk melihat & menghapus media dari koleksi pribadi (ditolak `401` setelah logout). |
| `/creator-studio` | Creator Studio | Hanya muncul di menu & hanya dapat diakses oleh role `creator` (ditolak `401` jika belum login, `403` jika role `user`). |

---

## ☁️ Panduan Deployment Production (Nilai Tambah: Railway + Vercel / Render / Netlify)

Proyek ini sudah disiapkan agar dapat langsung di-deploy **terpisah antara Backend dan Frontend** dengan konfigurasi HTTPS & CORS production:

### 1. Deploy Backend API ke Railway (atau Render / Fly.io)
File yang sudah disiapkan: `Dockerfile`, `docker/entrypoint.sh`, `railway.json`, `render.yaml`, `TrustProxies` (`bootstrap/app.php`), pemaksaan skema HTTPS (`AppServiceProvider.php`), dan auto-bootstrap (`php artisan flipplay:bootstrap`).

1. **Push proyek ini ke repositori GitHub** Anda (`git push -u origin main`).
2. Buka **Railway** (`https://railway.app`) → **New Project → Deploy from GitHub Repo** → pilih repo ini (Root Directory: `/`).
3. Railway akan otomatis mendeteksi `Dockerfile` dan `railway.json` (healthcheck `/api/health`).
4. Set **Environment Variables** pada service Backend di Railway:
   ```env
   APP_NAME=FlipPlay
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://<nama-domain-railway-anda>.up.railway.app
   APP_KEY=base64:...   # atau biarkan kosong agar entrypoint men-generate otomatis
   JWT_SECRET=...       # atau biarkan kosong agar entrypoint men-generate otomatis
   JWT_ALGO=HS256
   AUTH_GUARD=api
   DB_CONNECTION=sqlite
   CORS_ALLOWED_ORIGINS=https://<nama-app-vercel-anda>.vercel.app
   ```
5. Generate Domain publik di menu **Settings → Networking → Generate Domain** pada Railway.
6. Verifikasi backend publik dengan membuka `https://<backend-url>/api/health` dan `https://<backend-url>/api/media`.

### 2. Deploy Frontend Standalone ke Vercel (atau Netlify / Cloudflare Pages)
Folder frontend terpisah sudah disiapkan lengkap di direktori **`frontend/`** (`frontend/package.json`, `frontend/vite.config.js`, `frontend/vercel.json`, `frontend/.env.example`).

1. Buka **Vercel** (`https://vercel.com`) → **Add New Project** → pilih repo GitHub yang sama.
2. Pada pengaturan proyek Vercel:
   - **Root Directory:** `frontend`
   - **Framework Preset:** `Vite`
   - **Build Command:** `npm run build`
   - **Output Directory:** `dist`
3. Tambahkan **Environment Variable** di Vercel:
   ```env
   VITE_API_BASE_URL=https://<nama-domain-railway-anda>.up.railway.app/api
   ```
4. Klik **Deploy** hingga mendapatkan URL publik frontend (contoh: `https://flipplay-web.vercel.app`).
5. **Kembali ke Railway** dan pastikan variabel `CORS_ALLOWED_ORIGINS` berisi URL publik Vercel persis (tanpa `/` di akhir):
   ```env
   CORS_ALLOWED_ORIGINS=https://flipplay-web.vercel.app
   ```
6. Buka URL Vercel tersebut dari browser atau perangkat lain (HP/laptop berbeda), lalu uji Login, Register, Creator Studio, Upload File (`FormData`), dan Logout!

