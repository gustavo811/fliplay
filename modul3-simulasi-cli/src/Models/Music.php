<?php

// Mengaktifkan mode tipe data ketat
declare(strict_types=1);

namespace FlipPlay\Models;

/**
 * ============================================================================
 * CLASS: Music
 * ============================================================================
 * KONSEP OOP:
 * 1. Inheritance (Pewarisan) : Menggunakan keyword 'extends Media'.
 *    Class Music mewarisi sifat dasar media dari parent class Media.
 * 2. Encapsulation (Enkapsulasi): Properti spesifik musik ($artist dan $album)
 *    diberi modifier 'private' agar terlindungi dari modifikasi langsung.
 * 3. Polymorphism (Polimorfisme): Mengoverride method getType(), getDetails(), dan play()
 *    khusus untuk entitas musik/audio.
 */
class Music extends Media
{
    /**
     * PROPERTI KHUSUS MUSIK (Private Encapsulation):
     * Hanya dapat diakses dan diubah oleh method di dalam class Music ini.
     */
    private string $artist;  // Nama penyanyi / band pembuat musik
    private string $album;   // Nama album musik

    /**
     * CONSTRUCTOR SUBCLASS:
     * 
     * @param string $id          ID unik musik
     * @param string $title       Judul lagu
     * @param int    $duration    Durasi dalam menit
     * @param string $genre       Genre musik (Rock, Pop, Jazz, dll.)
     * @param int    $releaseYear Tahun perilisan lagu
     * @param string $artist      Nama artis/penyanyi
     * @param string $album       Nama album musik
     */
    public function __construct(
        string $id,
        string $title,
        int $duration,
        string $genre,
        int $releaseYear,
        string $artist,
        string $album
    ) {
        // KONSEP OOP: Memanggil constructor parent (Media)
        // Memastikan inisialisasi properti dasar tetap ditangani oleh class induk.
        parent::__construct($id, $title, $duration, $genre, $releaseYear);

        // Inisialisasi properti khusus class Music
        $this->artist = $artist;
        $this->album = $album;
    }

    /**
     * GETTER: Mengambil nama artis/penyanyi
     */
    public function getArtist(): string
    {
        return $this->artist;
    }

    /**
     * GETTER: Mengambil nama album
     */
    public function getAlbum(): string
    {
        return $this->album;
    }

    /**
     * IMPLEMENTASI ABSTRACT METHOD: getType()
     * Mengembalikan identitas tipe media 'Music'.
     */
    public function getType(): string
    {
        return 'Music';
    }

    /**
     * IMPLEMENTASI ABSTRACT METHOD: getDetails() (POLIMORFISME)
     * Mengembalikan rincian informasi musik termasuk nama artis dan album.
     */
    public function getDetails(): string
    {
        return sprintf(
            "[ID: %s] MUSIK: %s (%d)\n" .
            "  - Artis      : %s\n" .
            "  - Album      : %s\n" .
            "  - Genre      : %s\n" .
            "  - Durasi     : %s (%d menit)",
            $this->id,                   // Properti protected dari Media
            $this->title,                // Properti protected dari Media
            $this->releaseYear,          // Properti protected dari Media
            $this->artist,               // Properti private milik Music
            $this->album,                // Properti private milik Music
            $this->genre,                // Properti protected dari Media
            $this->getFormattedDuration(),// Method warisan dari Media
            $this->duration              // Properti protected dari Media
        );
    }

    /**
     * IMPLEMENTASI ABSTRACT METHOD: play() (POLIMORFISME)
     * Mensimulasikan pemutaran audio trek musik di platform FlipPlay.
     */
    public function play(): string
    {
        return "🎵 Memutar Trek Musik: \"{$this->title}\" oleh {$this->artist} [Album: {$this->album}]...";
    }
}
