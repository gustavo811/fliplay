<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with initial FlipPlay data.
     */
    public function run(): void
    {
        // 1. Buat Pengguna FlipPlay
        $user1 = User::create([
            'name' => 'Ahmad Fadillah',
            'email' => 'ahmad.fadillah@flipplay.id',
            'password' => Hash::make('password123'),
        ]);

        $user2 = User::create([
            'name' => 'Rian Pratama',
            'email' => 'rian.pratama@flipplay.id',
            'password' => Hash::make('password123'),
        ]);

        // 2. Buat Data Media (Film & Musik)
        $movie1 = Media::create([
            'title' => 'Inception',
            'type' => 'movie',
            'genre' => 'Sci-Fi / Thriller',
            'duration' => 148,
            'release_year' => 2010,
            'director' => 'Christopher Nolan',
            'resolution' => '4K UHD',
        ]);

        $movie2 = Media::create([
            'title' => 'Interstellar',
            'type' => 'movie',
            'genre' => 'Sci-Fi / Adventure',
            'duration' => 169,
            'release_year' => 2014,
            'director' => 'Christopher Nolan',
            'resolution' => '4K UHD',
        ]);

        $movie3 = Media::create([
            'title' => 'Pengabdi Setan 2: Communion',
            'type' => 'movie',
            'genre' => 'Horror',
            'duration' => 119,
            'release_year' => 2022,
            'director' => 'Joko Anwar',
            'resolution' => '1080p FHD',
        ]);

        $music1 = Media::create([
            'title' => 'Bohemian Rhapsody',
            'type' => 'music',
            'genre' => 'Rock',
            'duration' => 6,
            'release_year' => 1975,
            'artist' => 'Queen',
            'album' => 'A Night at the Opera',
        ]);

        $music2 = Media::create([
            'title' => 'Komang',
            'type' => 'music',
            'genre' => 'Pop / Akustik',
            'duration' => 4,
            'release_year' => 2022,
            'artist' => 'Raim Laode',
            'album' => 'Single Komang',
        ]);

        $music3 = Media::create([
            'title' => 'Viva La Vida',
            'type' => 'music',
            'genre' => 'Alternative Rock',
            'duration' => 4,
            'release_year' => 2008,
            'artist' => 'Coldplay',
            'album' => 'Viva la Vida or Death and All His Friends',
        ]);

        // 3. Hubungkan data relasi many-to-many (Koleksi Awal)
        // Ahmad Fadillah menyimpan film Inception dan musik Komang
        $user1->media()->attach([$movie1->id, $music2->id]);

        // Rian Pratama menyimpan film Interstellar dan musik Bohemian Rhapsody
        $user2->media()->attach([$movie2->id, $music1->id]);
    }
}
