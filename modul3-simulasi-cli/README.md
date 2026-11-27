# Prototipe Engine Backend FlipPlay (PHP OOP)

Tugas Demo Praktikum Pemrograman Web - Modul 3  
**Informatics Laboratory - Universitas Muhammadiyah Malang (UMM)**

---

## 📌 Deskripsi Proyek
Proyek ini merupakan prototipe backend engine sederhana untuk platform media streaming **FlipPlay** berbasis Command Line Interface (CLI). Dibangun menggunakan bahasa PHP dengan menerapkan konsep murni **Object-Oriented Programming (OOP)**.

---

## 📂 Struktur Direktori
```text
Demo modul 3/
├── src/
│   ├── Models/
│   │   ├── Media.php           # Abstract Base Class (ID, judul, durasi, genre, tahun)
│   │   ├── Movie.php           # Subclass dari Media (spesifik sutradara & resolusi)
│   │   ├── Music.php           # Subclass dari Media (spesifik artis & album)
│   │   └── User.php            # Class Pengguna & playlist/koleksi pribadi
│   └── Services/
│       └── MediaLibrary.php    # Service katalog media (add, list, search)
├── index.php                   # Entry point utama simulasi terminal
└── README.md                   # Dokumentasi proyek
```

---

## 🎯 Pemenuhan Ketentuan Modul

| No | Ketentuan Demo | Implementasi dalam Kode |
|---|---|---|
| 1 | **Minimal 3 Class** | Terdapat 5 class: `Media`, `Movie`, `Music`, `User`, `MediaLibrary`. |
| 2 | **Menerapkan Constructor (`__construct`)** | Diimplementasikan di setiap class untuk inisialisasi properti objek. |
| 3 | **Memiliki Property dan Method** | Tiap class memiliki state (properti) dan behavior (metode) sesuai perannya. |
| 4 | **Access Modifier Tepat** | • `protected`: pada parent class `Media` agar dapat diakses oleh subclass.<br>• `private`: enkapsulasi properti khusus anak/layanan.<br>• `public`: antarmuka publik method dan getter. |
| 5 | **Inheritance Sederhana** | `Movie extends Media` dan `Music extends Media`, memanfaatkan pemanggilan `parent::__construct()` dan override method abstract (*Polymorphism*). |
| 6 | **Type Hinting & Return Type** | Semua argumen method dan return type dideklarasikan secara eksplisit (`string`, `int`, `bool`, `void`, `?Media`, `array`) dengan `declare(strict_types=1);`. |
| 7 | **Penggunaan Namespace** | Memakai namespace `FlipPlay\Models` dan `FlipPlay\Services` dengan PSR-4 autoloader. |
| 8 | **File Utama `index.php`** | `index.php` sebagai entry point untuk mengeksekusi simulasi lengkap. |

---

## 🚀 Alur Simulasi (Sesuai Ketentuan Demo)

1. **Menambahkan Media ke Library**: Memasukkan objek film (`Movie`) dan musik (`Music`) ke dalam instance `MediaLibrary`.
2. **Menampilkan Daftar Media**: Menampilkan seluruh katalog media dalam bentuk tabel informasi.
3. **Mencari Media Berdasarkan Judul**: Melakukan pencarian judul media (studi kasus: ditemukan dan tidak ditemukan).
4. **Menampilkan Informasi Detail Media**: Menampilkan detail spesifik masing-masing media berdasarkan tipe polimorfismenya (`getDetails()` dan `play()`).
5. **Koleksi Media Pengguna**: 
   - Membuat akun pengguna (`User`).
   - Menambahkan media ke koleksi pribadi pengguna.
   - Menangani pencegahan duplikasi media di koleksi.
   - Memutar (*streaming playback*) media dari koleksi pengguna.

---

## ▶️ Cara Menjalankan

Buka terminal pada direktori proyek ini, lalu jalankan perintah:

```bash
php index.php
```

