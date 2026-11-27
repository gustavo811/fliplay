<?php

// Mengaktifkan pengecekan tipe data ketat
declare(strict_types=1);

namespace FlipPlay\Models;

/**
 * ============================================================================
 * CLASS: User
 * ============================================================================
 * KONSEP OOP:
 * 1. Encapsulation (Enkapsulasi): Semua data pengguna ($userId, $name, $email, $collection)
 *    disimpan dalam properti 'private'. Modifikasi daftar koleksi hanya boleh dilakukan
 *    melalui method resmi (addToCollection, removeFromCollection).
 * 2. Object Type Hinting & Polymorphism: Method addToCollection(Media $media)
 *    menerima tipe objek 'Media'. Artinya objek 'Movie' maupun 'Music' dapat diterima
 *    tanpa membedakan tipe spesifiknya (Liskov Substitution Principle).
 */
class User
{
    /**
     * PROPERTI PRIVATE (Enkapsulasi):
     * Mencegah akses langsung dari luar objek untuk menjaga integritas data pengguna.
     */
    private string $userId;  // ID unik akun pengguna (misal: 'USR001')
    private string $name;    // Nama lengkap pengguna
    private string $email;   // Alamat email pengguna

    /**
     * Array untuk menyimpan koleksi/playlist media pribadi milik pengguna.
     * Menggunakan associative array dengan kunci ID Media: ['MOV001' => ObjekMovie, ...]
     * 
     * @var Media[]
     */
    private array $collection = [];

    /**
     * CONSTRUCTOR:
     * Menginisialisasi data profil akun pengguna baru.
     * 
     * @param string $userId ID akun pengguna
     * @param string $name   Nama lengkap pengguna
     * @param string $email  Alamat email pengguna
     */
    public function __construct(string $userId, string $name, string $email)
    {
        $this->userId = $userId;
        $this->name = $name;
        $this->email = $email;
    }

    /**
     * GETTER: Mengambil ID pengguna
     */
    public function getUserId(): string
    {
        return $this->userId;
    }

    /**
     * GETTER: Mengambil nama pengguna
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * GETTER: Mengambil email pengguna
     */
    public function getEmail(): string
    {
        return $this->email;
    }

    /**
     * METHOD: addToCollection
     * Menambahkan media (bisa Movie atau Music) ke dalam daftar koleksi pribadi.
     * 
     * TYPE HINTING:
     * - Parameter 'Media $media' memastikan hanya objek turunan Media yang bisa masuk.
     * - Return type ': bool' mengembalikan true jika sukses, false jika sudah pernah ditambahkan.
     * 
     * @param Media $media Objek media yang ingin ditambahkan
     * @return bool Status keberhasilan penambahan
     */
    public function addToCollection(Media $media): bool
    {
        // Validasi: Cek apakah media sudah ada di dalam koleksi untuk mencegah duplikasi
        if ($this->hasInCollection($media->getId())) {
            return false; // Gagal karena sudah ada
        }

        // Simpan objek media ke dalam koleksi dengan key ID media
        $this->collection[$media->getId()] = $media;
        return true; // Berhasil ditambahkan
    }

    /**
     * METHOD: removeFromCollection
     * Menghapus media dari koleksi berdasarkan ID media.
     * 
     * @param string $mediaId ID media yang ingin dihapus
     * @return bool True jika berhasil dihapus, false jika tidak ditemukan
     */
    public function removeFromCollection(string $mediaId): bool
    {
        if ($this->hasInCollection($mediaId)) {
            unset($this->collection[$mediaId]); // Menghapus item dari array
            return true;
        }
        return false;
    }

    /**
     * METHOD: hasInCollection
     * Mengecek apakah ID media tertentu sudah tersimpan di dalam koleksi.
     * 
     * @param string $mediaId ID media yang dicari
     * @return bool True jika ada di koleksi, false jika tidak
     */
    public function hasInCollection(string $mediaId): bool
    {
        return isset($this->collection[$mediaId]);
    }

    /**
     * METHOD: getCollection
     * Mengambil semua daftar objek media yang ada di koleksi pengguna dalam bentuk array numerik.
     * 
     * @return Media[] Array berisi objek-objek Media
     */
    public function getCollection(): array
    {
        // array_values() mengubah array asosiatif menjadi array berindeks angka [0, 1, 2, ...]
        return array_values($this->collection);
    }

    /**
     * METHOD: getCollectionCount
     * Menghitung total jumlah media yang disimpan oleh pengguna saat ini.
     * 
     * @return int Jumlah item
     */
    public function getCollectionCount(): int
    {
        return count($this->collection);
    }
}
