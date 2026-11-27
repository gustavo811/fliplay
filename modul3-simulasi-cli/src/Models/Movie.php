<?php

// Mengaktifkan pengecekan tipe data ketat
declare(strict_types=1);

namespace FlipPlay\Models;

/**
 * ============================================================================
 * CLASS: Movie
 * ============================================================================
 * KONSEP OOP:
 * 1. Inheritance (Pewarisan) : Menggunakan keyword 'extends Media'.
 *    Class Movie otomatis mewarisi seluruh properti dan method milik class Media.
 * 2. Encapsulation (Enkapsulasi): Menyembunyikan properti internal dengan modifier 'private'.
 * 3. Polymorphism (Polimorfisme): Mengimplementasikan method abstrak dari parent
 *    (getType, getDetails, play) sesuai karakteristik khusus sebuah film.
 */
class Movie extends Media
{
    /**
     * PROPERTI KHUSUS FILM DENGAN MODIFIER 'private':
     * Modifier 'private' berarti properti ini HANYA BISA diakses oleh class Movie ini saja.
     * Class lain maupun class induk (Media) tidak dapat mengaksesnya secara langsung.
     */
    private string $director;    // Nama sutradara film
    private string $resolution;  // Kualitas resolusi film (contoh: 4K UHD, 1080p FHD)

    /**
     * CONSTRUCTOR SUBCLASS:
     * Menerima parameter data umum media + parameter data khusus film.
     * 
     * @param string $id          ID unik film
     * @param string $title       Judul film
     * @param int    $duration    Durasi dalam menit
     * @param string $genre       Genre film (Sci-Fi, Horror, dll.)
     * @param int    $releaseYear Tahun rilis
     * @param string $director    Sutradara film
     * @param string $resolution  Resolusi pemutaran (memiliki nilai default '1080p FHD')
     */
    public function __construct(
        string $id,
        string $title,
        int $duration,
        string $genre,
        int $releaseYear,
        string $director,
        string $resolution = '1080p FHD'
    ) {
        // KONSEP OOP: Pemanggilan Constructor Parent
        // 'parent::__construct()' mengeksekusi constructor milik class induk (Media)
        // agar properti warisan ($id, $title, $duration, $genre, $releaseYear) terisi.
        parent::__construct($id, $title, $duration, $genre, $releaseYear);

        // Mengisi properti khusus milik class Movie
        $this->director = $director;
        $this->resolution = $resolution;
    }

    /**
     * GETTER: Mengambil nama sutradara
     */
    public function getDirector(): string
    {
        return $this->director;
    }

    /**
     * GETTER: Mengambil informasi resolusi video
     */
    public function getResolution(): string
    {
        return $this->resolution;
    }

    /**
     * IMPLEMENTASI ABSTRACT METHOD: getType()
     * Memberitahukan bahwa objek ini bertipe 'Movie'.
     */
    public function getType(): string
    {
        return 'Movie';
    }

    /**
     * IMPLEMENTASI ABSTRACT METHOD: getDetails() (POLIMORFISME)
     * Mengembalikan rincian informasi film termasuk sutradara dan resolusi.
     * Menggunakan format string terstruktur dengan sprintf().
     */
    public function getDetails(): string
    {
        return sprintf(
            "[ID: %s] FILM: %s (%d)\n" .
            "  - Genre      : %s\n" .
            "  - Durasi     : %s (%d menit)\n" .
            "  - Sutradara  : %s\n" .
            "  - Resolusi   : %s",
            $this->id,                   // Properti protected warisan dari parent
            $this->title,                // Properti protected warisan dari parent
            $this->releaseYear,          // Properti protected warisan dari parent
            $this->genre,                // Properti protected warisan dari parent
            $this->getFormattedDuration(),// Method warisan dari parent
            $this->duration,             // Properti protected warisan dari parent
            $this->director,             // Properti private milik Movie
            $this->resolution            // Properti private milik Movie
        );
    }

    /**
     * IMPLEMENTASI ABSTRACT METHOD: play() (POLIMORFISME)
     * Mensimulasikan pemutaran konten film di platform FlipPlay.
     */
    public function play(): string
    {
        return "▶ Memutar Film: \"{$this->title}\" [{$this->resolution}] diputar dengan audio surround...";
    }
}
