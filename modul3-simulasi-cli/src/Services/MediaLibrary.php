<?php

// Mengaktifkan pengecekan tipe data ketat
declare(strict_types=1);

// Namespace untuk layer Services (pengelola logika bisnis / repositori data)
namespace FlipPlay\Services;

// Mengimpor class Media dari namespace Models agar dapat digunakan di class ini
use FlipPlay\Models\Media;

/**
 * ============================================================================
 * CLASS: MediaLibrary (Service Layer)
 * ============================================================================
 * KONSEP OOP:
 * 1. Single Responsibility Principle (SRP):
 *    Class ini memiliki satu tugas utama, yaitu mengelola katalog media FlipPlay
 *    (penyimpanan, pendaftaran media baru, pencarian, dan pengambilan data).
 * 2. Type Hinting & Nullable Types:
 *    Menggunakan pengetikan data yang ketat seperti parameter 'Media $media'
 *    dan return type '?Media' (bisa menghasilkan objek Media atau null jika tidak ketemu).
 */
class MediaLibrary
{
    /**
     * PROPERTI PRIVATE (Enkapsulasi):
     * Array penyimpanan internal untuk menampung seluruh objek media.
     * Menggunakan ID media sebagai key array untuk pencarian cepat: ['MOV001' => ObjekMovie]
     * 
     * @var Media[]
     */
    private array $items = [];

    /**
     * METHOD: addMedia
     * Menambahkan media baru (Movie atau Music) ke dalam library.
     * 
     * - Parameter: 'Media $media' (Polymorphism: menerima turunan Media apapun).
     * - Return type: ': void' (menandakan method tidak mengembalikan nilai apapun).
     * 
     * @param Media $media Objek media yang akan dimasukkan
     */
    public function addMedia(Media $media): void
    {
        $this->items[$media->getId()] = $media;
    }

    /**
     * METHOD: getAllMedia
     * Mengambil semua daftar media yang terdaftar di library.
     * 
     * @return Media[] Array berisi semua objek media
     */
    public function getAllMedia(): array
    {
        // Mengembalikan array berindeks numerik dari seluruh nilai pada array $items
        return array_values($this->items);
    }

    /**
     * METHOD: getMediaById
     * Mengambil satu media berdasarkan ID uniknya.
     * 
     * KONSEP: Nullable Return Type (?Media)
     * Tanda tanya (?) berarti nilai kembalian bisa berupa objek 'Media',
     * atau bisa bernilai 'null' jika ID tidak terdaftar di library.
     * 
     * @param string $id ID media yang dicari
     * @return Media|null Objek media atau null
     */
    public function getMediaById(string $id): ?Media
    {
        // Null Coalescing Operator (??): jika key $id ada, kembalikan item; jika tidak, kembalikan null
        return $this->items[$id] ?? null;
    }

    /**
     * METHOD: findMediaByTitle
     * Mencari media pertama yang judulnya mengandung kata kunci pencarian.
     * 
     * - Menggunakan strtolower() agar pencarian tidak sensitif huruf besar/kecil (case-insensitive).
     * - Menggunakan str_contains() untuk memeriksa substring pencarian.
     * 
     * @param string $title Kata kunci judul media
     * @return Media|null Objek media pertama yang cocok atau null
     */
    public function findMediaByTitle(string $title): ?Media
    {
        $searchTerm = strtolower(trim($title));

        foreach ($this->items as $media) {
            // Cek apakah judul media mengandung searchTerm
            if (str_contains(strtolower($media->getTitle()), $searchTerm)) {
                return $media; // Langsung kembalikan media yang ditemukan
            }
        }

        return null; // Jika selesai looping dan tidak ada yang cocok
    }

    /**
     * METHOD: search
     * Melakukan pencarian menyeluruh berdasarkan judul atau genre media.
     * 
     * @param string $keyword Kata kunci pencarian (judul / genre)
     * @return Media[] Kumpulan media yang cocok
     */
    public function search(string $keyword): array
    {
        $searchTerm = strtolower(trim($keyword));
        $results = [];

        foreach ($this->items as $media) {
            // Cocokkan dengan judul ATAU genre media
            if (
                str_contains(strtolower($media->getTitle()), $searchTerm) ||
                str_contains(strtolower($media->getGenre()), $searchTerm)
            ) {
                $results[] = $media;
            }
        }

        return $results;
    }

    /**
     * METHOD: count
     * Mengembalikan jumlah total item media yang saat ini tersimpan di library.
     * 
     * @return int Jumlah total media
     */
    public function count(): int
    {
        return count($this->items);
    }
}
