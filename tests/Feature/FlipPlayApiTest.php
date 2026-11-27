<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FlipPlayApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed data dasar
        $this->seed();
    }

    /**
     * Skenario 1: Menampilkan daftar seluruh media yang tersedia di FlipPlay.
     */
    public function test_can_get_all_media(): void
    {
        $response = $this->getJson('/api/media');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'title',
                        'type',
                        'genre',
                        'duration',
                        'duration_formatted',
                        'release_year',
                        'created_at',
                    ],
                ],
                'links',
                'meta',
            ]);
    }

    /**
     * Skenario 2: Mencari media berdasarkan judul (query filter pada endpoint index).
     */
    public function test_can_search_media_by_title(): void
    {
        $response = $this->getJson('/api/media?title=Inception');

        $response->assertStatus(200)
            ->assertJsonFragment(['title' => 'Inception'])
            ->assertJsonMissing(['title' => 'Interstellar']);
    }

    /**
     * Skenario 3: Menambahkan media baru (Film) ke dalam sistem [Happy Path].
     */
    public function test_can_create_new_movie(): void
    {
        $payload = [
            'title' => 'Dune: Part Two',
            'type' => 'movie',
            'genre' => 'Sci-Fi / Adventure',
            'duration' => 166,
            'release_year' => 2024,
            'director' => 'Denis Villeneuve',
            'resolution' => '4K UHD',
        ];

        $response = $this->postJson('/api/media', $payload);

        $response->assertStatus(201)
            ->assertJsonFragment(['title' => 'Dune: Part Two'])
            ->assertJsonFragment(['director' => 'Denis Villeneuve']);

        $this->assertDatabaseHas('media', ['title' => 'Dune: Part Two']);
    }

    /**
     * Skenario 4: Menambahkan media baru (Musik) ke dalam sistem [Happy Path].
     */
    public function test_can_create_new_music(): void
    {
        $payload = [
            'title' => 'Sialan',
            'type' => 'music',
            'genre' => 'Pop',
            'duration' => 3,
            'release_year' => 2023,
            'artist' => 'Adrian Khalif & Juicy Luicy',
            'album' => 'Non-Album Single',
        ];

        $response = $this->postJson('/api/media', $payload);

        $response->assertStatus(201)
            ->assertJsonFragment(['title' => 'Sialan'])
            ->assertJsonFragment(['artist' => 'Adrian Khalif & Juicy Luicy']);

        $this->assertDatabaseHas('media', ['title' => 'Sialan']);
    }

    /**
     * Skenario 5: Gagal menambahkan media dengan judul kosong [Validation Error 422].
     */
    public function test_cannot_create_media_with_empty_title(): void
    {
        $payload = [
            'title' => '',
            'type' => 'movie',
            'genre' => 'Action',
            'duration' => 120,
            'release_year' => 2023,
        ];

        $response = $this->postJson('/api/media', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title'])
            ->assertJsonFragment(['Judul media wajib diisi.']);
    }

    /**
     * Skenario 6: Gagal menambahkan media dengan judul duplikat [Validation Error 422].
     */
    public function test_cannot_create_duplicate_media_title(): void
    {
        $payload = [
            'title' => 'Inception', // Sudah ada dari seeder
            'type' => 'movie',
            'genre' => 'Sci-Fi',
            'duration' => 148,
            'release_year' => 2010,
        ];

        $response = $this->postJson('/api/media', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title'])
            ->assertJsonFragment(['Judul media sudah terdaftar di sistem.']);
    }

    /**
     * Skenario 7: Menampilkan detail satu media beserta pengguna yang memasukkannya ke koleksi [whenLoaded].
     */
    public function test_can_get_media_detail_with_users_relation(): void
    {
        $inception = Media::where('title', 'Inception')->firstOrFail();

        $response = $this->getJson("/api/media/{$inception->id}");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'title',
                    'director',
                    'saved_by_users' => [
                        '*' => ['id', 'name', 'email'],
                    ],
                ],
            ])
            ->assertJsonFragment(['name' => 'Ahmad Fadillah']);
    }

    /**
     * Skenario 8: Mengupdate data media (PATCH) [Happy Path].
     */
    public function test_can_update_media(): void
    {
        $inception = Media::where('title', 'Inception')->firstOrFail();

        $response = $this->patchJson("/api/media/{$inception->id}", [
            'genre' => 'Sci-Fi / Mind-Bending Thriller',
        ]);

        $response->assertStatus(200)
            ->assertJsonFragment(['genre' => 'Sci-Fi / Mind-Bending Thriller']);

        $this->assertDatabaseHas('media', [
            'id' => $inception->id,
            'genre' => 'Sci-Fi / Mind-Bending Thriller',
        ]);
    }

    /**
     * Skenario 9: Menghapus media dari sistem [Happy Path].
     */
    public function test_can_delete_media(): void
    {
        $media = Media::create([
            'title' => 'Media Sementara',
            'type' => 'music',
            'genre' => 'Pop',
            'duration' => 3,
            'release_year' => 2021,
        ]);

        $response = $this->deleteJson("/api/media/{$media->id}");

        $response->assertStatus(200)
            ->assertJson(['message' => 'Media berhasil dihapus dari sistem FlipPlay']);

        $this->assertDatabaseMissing('media', ['id' => $media->id]);
    }

    /**
     * Skenario 10: Menampilkan koleksi media yang dimiliki seorang pengguna.
     */
    public function test_can_get_user_collection(): void
    {
        $user = User::where('email', 'ahmad.fadillah@flipplay.id')->firstOrFail();

        $response = $this->getJson("/api/users/{$user->id}/media");

        $response->assertStatus(200)
            ->assertJsonFragment(['title' => 'Inception'])
            ->assertJsonFragment(['title' => 'Komang']);
    }

    /**
     * Skenario 11: Menambahkan media ke dalam koleksi pribadi pengguna [Happy Path].
     */
    public function test_can_add_media_to_user_collection(): void
    {
        $user = User::where('email', 'ahmad.fadillah@flipplay.id')->firstOrFail();
        $media = Media::where('title', 'Interstellar')->firstOrFail(); // Belum ada di koleksi user ini

        $response = $this->postJson("/api/users/{$user->id}/media", [
            'media_id' => $media->id,
        ]);

        $response->assertStatus(200)
            ->assertJson(['message' => 'Media berhasil ditambahkan ke koleksi pengguna.']);

        $this->assertDatabaseHas('media_user', [
            'user_id' => $user->id,
            'media_id' => $media->id,
        ]);
    }

    /**
     * Skenario 12: Gagal menambahkan media yang sama dua kali ke koleksi pengguna yang sama [Error 422].
     */
    public function test_cannot_add_duplicate_media_to_same_user_collection(): void
    {
        $user = User::where('email', 'ahmad.fadillah@flipplay.id')->firstOrFail();
        $media = Media::where('title', 'Inception')->firstOrFail(); // Sudah ada dari seeder

        $response = $this->postJson("/api/users/{$user->id}/media", [
            'media_id' => $media->id,
        ]);

        $response->assertStatus(422)
            ->assertJson(['message' => 'Media sudah ada di dalam koleksi pengguna ini.']);
    }

    /**
     * Skenario 13: Menghapus media dari koleksi pengguna [Happy Path].
     */
    public function test_can_remove_media_from_user_collection(): void
    {
        $user = User::where('email', 'ahmad.fadillah@flipplay.id')->firstOrFail();
        $media = Media::where('title', 'Inception')->firstOrFail();

        $response = $this->deleteJson("/api/users/{$user->id}/media/{$media->id}");

        $response->assertStatus(200)
            ->assertJson(['message' => 'Media berhasil dihapus dari koleksi pengguna.']);

        $this->assertDatabaseMissing('media_user', [
            'user_id' => $user->id,
            'media_id' => $media->id,
        ]);
    }

    /**
     * Skenario 14: Gagal menghapus media yang tidak ada di koleksi pengguna [Error 404].
     */
    public function test_cannot_remove_media_not_in_user_collection(): void
    {
        $user = User::where('email', 'ahmad.fadillah@flipplay.id')->firstOrFail();
        $media = Media::where('title', 'Interstellar')->firstOrFail(); // Tidak ada di koleksi Ahmad

        $response = $this->deleteJson("/api/users/{$user->id}/media/{$media->id}");

        $response->assertStatus(404)
            ->assertJson(['message' => 'Media tidak ditemukan di dalam koleksi pengguna ini.']);
    }
}
