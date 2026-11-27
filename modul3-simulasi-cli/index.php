<?php

/**
 * ============================================================================
 * FILE: index.php (Entry Point Simulasi Engine FlipPlay)
 * ============================================================================
 * Mata Kuliah : Praktikum Pemrograman Web
 * Modul       : 3 - Object-Oriented Programming (OOP) PHP
 * Topik       : Studi Kasus Engine Backend Platform Media "FlipPlay"
 * 
 * File ini bertindak sebagai satu-satunya entry point untuk menjalankan simulasi
 * seluruh fitur dan konsep OOP melalui command line / terminal.
 */

// Mengaktifkan pengecekan tipe data ketat di file utama
declare(strict_types=1);

/**
 * ============================================================================
 * BAGIAN 1: PSR-4 AUTOLOADER
 * ============================================================================
 * KONSEP:
 * Fungsi 'spl_autoload_register' digunakan untuk memuat file class secara dinamis.
 * Saat interpreter PHP menemukan pemanggilan class (misal: new Movie()),
 * autoloader ini akan mencari path file yang sesuai dengan namespace-nya,
 * sehingga kita TIDAK PERLU menulis ratusan baris 'require' atau 'include'.
 */
spl_autoload_register(function (string $class): void {
    // Prefix namespace yang digunakan proyek
    $prefix = 'FlipPlay\\';

    // Direktori fisik dasar tempat penyimpanan source code
    $baseDir = __DIR__ . '/src/';

    // Periksa apakah class yang dipanggil menggunakan prefix 'FlipPlay\'
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return; // Lewatkan jika bukan namespace FlipPlay
    }

    // Ambil nama class relatif setelah prefix (misal: "Models\Movie")
    $relativeClass = substr($class, $len);

    // Ganti backslash (\) pada namespace menjadi path direktori (/) lalu tambahkan ekstensi .php
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    // Jika file fisik ditemukan pada direktori, muat filenya ke memori
    if (file_exists($file)) {
        require_once $file;
    }
});

/**
 * ============================================================================
 * BAGIAN 2: IMPORT CLASS (USE STATEMENTS)
 * ============================================================================
 * Mengimpor class dari namespace yang sesuai agar bisa dipanggil langsung
 * tanpa harus menulis nama lengkap namespace-nya (Fully Qualified Class Name).
 */
use FlipPlay\Models\Media;
use FlipPlay\Models\Movie;
use FlipPlay\Models\Music;
use FlipPlay\Models\User;
use FlipPlay\Services\MediaLibrary;

/**
 * ============================================================================
 * BAGIAN 3: HELPER FUNCTION TAMPILAN TERMINAL
 * ============================================================================
 * Fungsi bantuan untuk mencetak header bagian agar output di terminal rapi dan terstruktur.
 */
function printHeader(string $title): void
{
    echo "\n" . str_repeat('=', 70) . "\n";
    echo "  " . strtoupper($title) . "\n";
    echo str_repeat('=', 70) . "\n";
}

function printSubHeader(string $title): void
{
    echo "\n" . str_repeat('-', 70) . "\n";
    echo ">> {$title}\n";
    echo str_repeat('-', 70) . "\n";
}

// ----------------------------------------------------------------------------
// BANNER UTAMA SIMULASI
// ----------------------------------------------------------------------------
echo "\n" . str_repeat('=', 70) . "\n";
echo "   🎬  FLIPPLAY MEDIA STREAMING ENGINE - SIMULASI OOP PHP  🎵\n";
echo "       Informatics Laboratory - Praktikum Pemrograman Web\n";
echo str_repeat('=', 70) . "\n";

// Inisialisasi Service MediaLibrary untuk mengelola katalog media
$library = new MediaLibrary();


/**
 * ============================================================================
 * SIMULASI 1: MENAMBAHKAN MEDIA KE DALAM LIBRARY
 * ============================================================================
 * KONSEP OOP:
 * - Instansiasi Objek: Menggunakan operator 'new' untuk membuat objek dari class Movie & Music.
 * - Constructor: Nilai awal (ID, judul, durasi, dll.) dikirim via constructor __construct.
 * - Polymorphism: Objek Movie dan Music sama-sama diterima oleh method addMedia(Media $media).
 */
printHeader("1. Menambahkan Media ke dalam Library");

// Membuat kumpulan objek film (Movie)
$movies = [
    new Movie('MOV001', 'Inception', 148, 'Sci-Fi / Thriller', 2010, 'Christopher Nolan', '4K UHD'),
    new Movie('MOV002', 'Interstellar', 169, 'Sci-Fi / Adventure', 2014, 'Christopher Nolan', '4K UHD'),
    new Movie('MOV003', 'The Odyssey', 173, 'Adventure / Fantasy', 2026, 'Christoper Nolan', '1080p FHD'),
];

// Membuat kumpulan objek musik (Music)
$musics = [
    new Music('MUS001', 'Bohemian Rhapsody', 6, 'Rock', 1975, 'Queen', 'A Night at the Opera'),
    new Music('MUS002', 'Bound 2', 4, 'Rap', 2013, 'Kanye West', 'Yeezus'),
    new Music('MUS003', 'Viva La Vida', 4, 'Alternative Rock', 2008, 'Coldplay', 'Viva la Vida or Death and All His Friends'),
];

// Memasukkan film ke dalam katalog library
echo "Menambahkan film ke Library:\n";
foreach ($movies as $movie) {
    $library->addMedia($movie);
    echo "  [+] Berhasil menambahkan Film : \"{$movie->getTitle()}\" (ID: {$movie->getId()})\n";
}

// Memasukkan musik ke dalam katalog library
echo "\nMenambahkan musik ke Library:\n";
foreach ($musics as $music) {
    $library->addMedia($music);
    echo "  [+] Berhasil menambahkan Musik: \"{$music->getTitle()}\" (ID: {$music->getId()})\n";
}

// Menampilkan total media yang tersimpan
echo "\nTotal media saat ini di library: {$library->count()} media.\n";


/**
 * ============================================================================
 * SIMULASI 2: MENAMPILKAN DAFTAR MEDIA YANG TERSEDIA
 * ============================================================================
 * KONSEP OOP:
 * - Mengambil seluruh objek dari library menggunakan method getAllMedia().
 * - Mengakses getter method pada setiap objek (getId, getType, getTitle, dll).
 */
printHeader("2. Menampilkan Daftar Media yang Tersedia di Library");

$allMedia = $library->getAllMedia();

// Mencetak header tabel
printf(
    "%-7s | %-7s | %-30s | %-16s | %-12s | %-5s\n",
    "ID",
    "Tipe",
    "Judul",
    "Genre",
    "Durasi",
    "Tahun"
);
echo str_repeat('-', 90) . "\n";

// Looping untuk menampilkan baris data media
foreach ($allMedia as $item) {
    printf(
        "%-7s | %-7s | %-30s | %-16s | %-12s | %-5d\n",
        $item->getId(),
        $item->getType(),
        mb_strimwidth($item->getTitle(), 0, 30, '...'),
        mb_strimwidth($item->getGenre(), 0, 16, '...'),
        $item->getFormattedDuration(),
        $item->getReleaseYear()
    );
}


/**
 * ============================================================================
 * SIMULASI 3: MENCARI MEDIA BERDASARKAN JUDUL
 * ============================================================================
 * Menguji kemampuan pencarian:
 * 1. Kasus kata kunci film ditemukan ("Inception")
 * 2. Kasus kata kunci musik ditemukan ("Komang")
 * 3. Kasus media yang tidak ada di library ("Spider-Man") -> menguji penanganan null
 */
printHeader("3. Mencari Media Berdasarkan Judul");

$searchQueries = ['Inception', 'Bound 2', 'Spider-Man'];

foreach ($searchQueries as $query) {
    echo "\n🔍 Mencari media dengan kata kunci: \"{$query}\"...\n";
    $result = $library->findMediaByTitle($query);

    // Pengecekan apakah hasil pencarian menghasilkan objek atau null
    if ($result !== null) {
        echo "   Ditemukan! [{$result->getType()}] \"{$result->getTitle()}\" (Tahun {$result->getReleaseYear()}) - ID: {$result->getId()}\n";
    } else {
        echo "   Media dengan judul \"{$query}\" TIDAK ditemukan di library.\n";
    }
}


/**
 * ============================================================================
 * SIMULASI 4: MENAMPILKAN DETAIL SUATU MEDIA (POLIMORFISME)
 * ============================================================================
 * KONSEP OOP:
 * - Polymorphism (Banyak Bentuk): Objek $sampleMovie dan $sampleMusic sama-sama
 *   memanggil method getDetails() dan play(), namun menghasilkan output yang berbeda
 *   sesuai implementasi masing-masing subclass.
 */
printHeader("4. Menampilkan Informasi Detail Suatu Media");

// Detail Film: menampilkan Sutradara & Resolusi
echo "Melihat detail media film (MOV001):\n";
$sampleMovie = $library->getMediaById('MOV001');
if ($sampleMovie) {
    echo $sampleMovie->getDetails() . "\n";
    echo "  Status Aksi  : " . $sampleMovie->play() . "\n";
}

// Detail Musik: menampilkan Artis & Album
echo "\nMelihat detail media musik (MUS002):\n";
$sampleMusic = $library->getMediaById('MUS002');
if ($sampleMusic) {
    echo $sampleMusic->getDetails() . "\n";
    echo "  Status Aksi  : " . $sampleMusic->play() . "\n";
}


/**
 * ============================================================================
 * SIMULASI 5: KOLEKSI MEDIA MILIK PENGGUNA
 * ============================================================================
 * KONSEP OOP:
 * - Hubungan Agregasi / Asosiasi: Objek User memiliki koleksi objek Media.
 * - Enkapsulasi: Manipulasi playlist dilindungi oleh method addToCollection()
 *   yang otomatis menolak penambahan media duplikat.
 */
printHeader("5. Simulasi Koleksi Media Milik Pengguna");

// 1. Membuat akun pengguna FlipPlay
$user = new User('USR001', 'Kaka Tiger', 'tiger.kaka@flipplay.id');

echo "Profil Pengguna:\n";
echo "  - Nama  : {$user->getName()}\n";
echo "  - Email : {$user->getEmail()}\n";
echo "  - ID    : {$user->getUserId()}\n\n";

echo "Aktivitas Pengguna Menambahkan Media ke Playlist/Koleksi Pribadi:\n";

// 2. Memilih beberapa media dari library untuk dimasukkan ke koleksi user
$itemsToAdd = [
    $library->getMediaById('MOV001'), // Inception
    $library->getMediaById('MUS001'), // Bohemian Rhapsody
    $library->getMediaById('MUS002'), // Bound 2
];

foreach ($itemsToAdd as $media) {
    // Memastikan objek valid bertipe Media sebelum ditambahkan
    if ($media instanceof Media) {
        $added = $user->addToCollection($media);
        if ($added) {
            echo "  [✓] Sukses menambahkan \"{$media->getTitle()}\" ({$media->getType()}) ke koleksi pribadi.\n";
        } else {
            echo "  [!] Media \"{$media->getTitle()}\" sudah ada di koleksi.\n";
        }
    }
}

// 3. Menguji pencegahan duplikasi data (menambahkan kembali Inception)
echo "\nMencoba menambahkan kembali \"Inception\" yang sudah ada di koleksi:\n";
if ($sampleMovie) {
    $reAdd = $user->addToCollection($sampleMovie);
    echo $reAdd
        ? "  [✓] Berhasil ditambahkan ulang.\n"
        : "  [!] Ditolak: \"{$sampleMovie->getTitle()}\" sudah ada di koleksi pribadi pengguna.\n";
}

// 4. Menampilkan seluruh isi koleksi pribadi pengguna dan memutarnya
printSubHeader("Daftar Koleksi Pribadi Pengguna: {$user->getName()} ({$user->getCollectionCount()} item)");

$userCollection = $user->getCollection();
foreach ($userCollection as $index => $item) {
    $num = $index + 1;
    echo "{$num}. [{$item->getType()}] {$item->getTitle()} ({$item->getReleaseYear()}) - Durasi: {$item->getFormattedDuration()}\n";
    echo "   " . $item->play() . "\n\n";
}

printHeader("SIMULASI FLIPPLAY ENGINE SELESAI DENGAN SUKSES");
