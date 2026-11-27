<?php

// Mengaktifkan pengecekan tipe data secara ketat (strict mode).
// Jika ada tipe data parameter atau return type yang tidak sesuai, PHP akan langsung melempar TypeError.
declare(strict_types=1);

// Namespace berfungsi untuk mengelompokkan class dan mencegah bentrok nama class dengan class lain.
namespace FlipPlay\Models;

/**
 * ============================================================================
 * CLASS: Media (Abstract Base Class)
 * ============================================================================
 * KONSEP OOP: Abstraction & Inheritance (Parent Class)
 * 
 * Class ini dideklarasikan sebagai 'abstract' karena merupakan cetak biru (blueprint)
 * umum untuk semua entitas media di FlipPlay.
 * 
 * - Mengapa Abstract? Karena di dunia nyata kita tidak memutar "Media" secara umum,
 *   melainkan jenis media yang spesifik seperti "Movie" (Film) atau "Music" (Lagu).
 * - Objek dari abstract class TIDAK BISA dibuat langsung menggunakan 'new Media()',
 *   melainkan harus diwarisi (extends) oleh class anak.
 */
abstract class Media
{
    /**
     * PROPERTI DENGAN ACCESS MODIFIER 'protected':
     * Modifier 'protected' memungkinkan properti ini diakses oleh:
     * 1. Class Media itu sendiri.
     * 2. Class-class anak yang mewarisinya (seperti Movie dan Music).
     * Namun TIDAK BISA diakses langsung dari luar class (misal: $media->id akan error).
     * 
     * Type Hinting:
     * - string : tipe data teks
     * - int    : tipe data bilangan bulat
     */
    protected string $id;           // ID unik media, contoh: 'MOV001', 'MUS001'
    protected string $title;        // Judul dari media
    protected int $duration;        // Durasi media dalam satuan menit
    protected string $genre;        // Kategori/genre media (Action, Rock, dll.)
    protected int $releaseYear;     // Tahun rilis media

    /**
     * CONSTRUCTOR (__construct)
     * Method khusus yang otomatis dieksekusi saat objek baru dibuat.
     * Berfungsi untuk menginisialisasi nilai awal dari properti-properti objek.
     * 
     * @param string $id          ID unik media
     * @param string $title       Judul media
     * @param int    $duration    Durasi dalam menit
     * @param string $genre       Genre/kategori media
     * @param int    $releaseYear Tahun perilisan
     */
    public function __construct(
        string $id,
        string $title,
        int $duration,
        string $genre,
        int $releaseYear
    ) {
        // Keyword '$this' merujuk ke instance objek saat ini
        $this->id = $id;
        $this->title = $title;
        $this->duration = $duration;
        $this->genre = $genre;
        $this->releaseYear = $releaseYear;
    }

    /**
     * ========================================================================
     * GETTER METHODS (Bagian dari Enkapsulasi / Encapsulation)
     * ========================================================================
     * Karena properti berstatus 'protected', kode luar membutuhkan method getter
     * dengan modifier 'public' untuk membaca nilai properti tersebut secara aman.
     * ': string' atau ': int' adalah Return Type Declaration (menjamin tipe return).
     */

    // Mengambil nilai ID media
    public function getId(): string
    {
        return $this->id;
    }

    // Mengambil judul media
    public function getTitle(): string
    {
        return $this->title;
    }

    // Mengambil durasi media dalam bentuk angka menit asli
    public function getDuration(): int
    {
        return $this->duration;
    }

    // Mengambil kategori genre media
    public function getGenre(): string
    {
        return $this->genre;
    }

    // Mengambil tahun rilis media
    public function getReleaseYear(): int
    {
        return $this->releaseYear;
    }

    /**
     * HELPER METHOD: getFormattedDuration
     * Mengonversi durasi menit menjadi teks yang ramah dibaca manusia.
     * Contoh: 148 menit -> "2 jam 28 mnt", 4 menit -> "4 mnt".
     * 
     * @return string Durasi terformat
     */
    public function getFormattedDuration(): string
    {
        if ($this->duration >= 60) {
            $hours = intdiv($this->duration, 60); // Pembagian bulat untuk jam
            $minutes = $this->duration % 60;      // Sisa bagi untuk menit
            return $minutes > 0 ? "{$hours} jam {$minutes} mnt" : "{$hours} jam";
        }
        return "{$this->duration} mnt";
    }

    /**
     * ========================================================================
     * ABSTRACT METHODS (Bagian dari Polimorfisme / Polymorphism)
     * ========================================================================
     * Method abstrak adalah "kontrak kerja":
     * - Tidak memiliki isi body kode di class ini.
     * - WAJIB diimplementasikan (dibuat isinya) oleh setiap class anak.
     * - Setiap class anak bebas menentukan implementasi spesifiknya masing-masing.
     */

    /**
     * Mengembalikan nama tipe media (misal: "Movie" atau "Music").
     */
    abstract public function getType(): string;

    /**
     * Menghasilkan teks informasi detail lengkap dari media.
     * (Format film dan musik akan berbeda sesuai properti masing-masing).
     */
    abstract public function getDetails(): string;

    /**
     * Menjalankan simulasi aksi pemutaran media.
     */
    abstract public function play(): string;
}
