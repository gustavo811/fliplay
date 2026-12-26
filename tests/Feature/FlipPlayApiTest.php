<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FlipPlayApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    /**
     * Helper untuk menghasilkan JWT Bearer Token milik user tertentu.
     */
    private function jwtHeaderFor(User $user): array
    {
        $token = auth('api')->login($user);

        return ['Authorization' => 'Bearer ' . $token];
    }

    // =========================================================================
    // A. PENGUJIAN AUTHENTICATION JWT (REGISTER, LOGIN, ME, LOGOUT)
    // =========================================================================

    public function test_user_can_register_and_receive_jwt_token(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Pengguna Baru',
            'email' => 'baru@flipplay.id',
            'password' => 'secret123',
            'role' => 'user',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'access_token',
                'token_type',
                'expires_in',
                'user' => ['id', 'name', 'email', 'role'],
            ])
            ->assertJsonFragment([
                'email' => 'baru@flipplay.id',
                'role' => 'user',
                'token_type' => 'bearer',
            ]);
    }

    public function test_user_can_login_and_get_me_with_jwt_token(): void
    {
        $loginResponse = $this->postJson('/api/login', [
            'email' => 'creator@flipplay.id',
            'password' => 'password123',
        ]);

        $loginResponse->assertStatus(200)
            ->assertJsonStructure(['access_token', 'token_type', 'expires_in', 'user']);

        $token = $loginResponse->json('access_token');

        $meResponse = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/me');

        $meResponse->assertStatus(200)
            ->assertJsonFragment([
                'email' => 'creator@flipplay.id',
                'role' => 'creator',
            ]);
    }

    public function test_login_fails_with_wrong_credentials(): void
    {
        $response = $this->postJson('/api/login', [
            'email' => 'creator@flipplay.id',
            'password' => 'salah-password',
        ]);

        $response->assertStatus(401)
            ->assertJson(['message' => 'Email atau password salah.']);
    }

    public function test_user_can_logout_and_token_is_invalidated(): void
    {
        $user = User::where('email', 'ahmad.fadillah@flipplay.id')->firstOrFail();
        $token = auth('api')->login($user);

        $logoutResponse = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/logout');

        $logoutResponse->assertStatus(200)
            ->assertJson(['message' => 'Logout berhasil. Token JWT telah dinonaktifkan.']);

        // Pastikan token yang sudah di-logout tidak bisa lagi dipakai mengakses /api/me
        auth('api')->forgetUser();
        $afterLogout = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/me');

        $afterLogout->assertStatus(401);
    }

    // =========================================================================
    // B. PUBLIC ROUTES VS PROTECTED ROUTES & ROLE-BASED ACCESS CONTROL
    // =========================================================================

    public function test_public_routes_can_be_accessed_without_token(): void
    {
        $this->getJson('/api/media')->assertStatus(200);

        $inception = Media::where('title', 'Inception')->firstOrFail();
        $this->getJson("/api/media/{$inception->id}")
            ->assertStatus(200)
            ->assertJsonFragment(['title' => 'Inception']);
    }

    public function test_protected_routes_reject_unauthenticated_requests_with_401(): void
    {
        $this->getJson('/api/me')->assertStatus(401);
        $this->getJson('/api/my-collection')->assertStatus(401);
        $this->getJson('/api/creator/media')->assertStatus(401);
        $this->postJson('/api/media', ['title' => 'Test'])->assertStatus(401);
    }

    public function test_role_user_is_forbidden_from_accessing_creator_studio_with_403(): void
    {
        $regularUser = User::where('email', 'ahmad.fadillah@flipplay.id')->firstOrFail();
        $headers = $this->jwtHeaderFor($regularUser);

        $this->withHeaders($headers)
            ->getJson('/api/creator/media')
            ->assertStatus(403);

        $this->withHeaders($headers)
            ->postJson('/api/creator/media', [
                'title' => 'Unauthorized Movie',
                'type' => 'movie',
                'genre' => 'Action',
                'duration' => 100,
                'release_year' => 2024,
            ])
            ->assertStatus(403);
    }

    // =========================================================================
    // C. CREATOR STUDIO CRUD & OWNERSHIP
    // =========================================================================

    public function test_creator_can_perform_crud_in_creator_studio(): void
    {
        Storage::fake('public');

        $creator = User::where('email', 'creator@flipplay.id')->firstOrFail();
        $headers = $this->jwtHeaderFor($creator);

        // 1. CREATE (dengan upload thumbnail)
        $createResponse = $this->withHeaders($headers)->post('/api/creator/media', [
            'title' => 'Dune: Part Two',
            'type' => 'movie',
            'genre' => 'Sci-Fi / Adventure',
            'duration' => 166,
            'release_year' => 2024,
            'director' => 'Denis Villeneuve',
            'resolution' => '4K UHD',
            'thumbnail' => UploadedFile::fake()->image('dune.jpg', 800, 600),
        ], ['Accept' => 'application/json']);

        $createResponse->assertStatus(201)
            ->assertJsonFragment(['title' => 'Dune: Part Two']);

        $createdId = $createResponse->json('data.id');
        $thumbnailPath = $createResponse->json('data.thumbnail_path');
        $this->assertNotNull($thumbnailPath);
        Storage::disk('public')->assertExists($thumbnailPath);

        // 2. INDEX & SHOW
        $this->withHeaders($headers)
            ->getJson('/api/creator/media')
            ->assertStatus(200)
            ->assertJsonFragment(['title' => 'Dune: Part Two']);

        $this->withHeaders($headers)
            ->getJson("/api/creator/media/{$createdId}")
            ->assertStatus(200)
            ->assertJsonFragment(['director' => 'Denis Villeneuve']);

        // 3. UPDATE
        $this->withHeaders($headers)
            ->patchJson("/api/creator/media/{$createdId}", [
                'genre' => 'Sci-Fi / Epic',
            ])
            ->assertStatus(200)
            ->assertJsonFragment(['genre' => 'Sci-Fi / Epic']);

        // 4. DELETE (juga menghapus thumbnail fisik)
        $this->withHeaders($headers)
            ->deleteJson("/api/creator/media/{$createdId}")
            ->assertStatus(200);

        $this->assertDatabaseMissing('media', ['id' => $createdId]);
        Storage::disk('public')->assertMissing($thumbnailPath);
    }

    public function test_creator_cannot_modify_other_creators_media(): void
    {
        $otherCreator = User::create([
            'name' => 'Creator Lain',
            'email' => 'other.creator@flipplay.id',
            'password' => 'password123',
            'role' => 'creator',
        ]);

        $inception = Media::where('title', 'Inception')->firstOrFail();

        $this->withHeaders($this->jwtHeaderFor($otherCreator))
            ->patchJson("/api/creator/media/{$inception->id}", ['genre' => 'Comedy'])
            ->assertStatus(403);
    }

    // =========================================================================
    // D. FILE UPLOAD, VALIDASI TIPE/UKURAN & AKSES URL PUBLIK
    // =========================================================================

    public function test_creator_can_upload_thumbnail_and_get_public_url(): void
    {
        Storage::fake('public');

        $creator = User::where('email', 'creator@flipplay.id')->firstOrFail();
        $inception = Media::where('title', 'Inception')->firstOrFail();

        $response = $this->withHeaders($this->jwtHeaderFor($creator))
            ->post("/api/creator/media/{$inception->id}/thumbnail", [
                'thumbnail' => UploadedFile::fake()->image('inception-cover.png', 1200, 800),
            ], ['Accept' => 'application/json']);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'thumbnail_url',
                'data' => ['id', 'thumbnail_path', 'thumbnail_url'],
            ]);

        $path = $response->json('data.thumbnail_path');
        Storage::disk('public')->assertExists($path);
        $this->assertStringContainsString('/storage/' . $path, $response->json('thumbnail_url'));
    }

    public function test_file_upload_rejects_invalid_file_type_and_oversized_file(): void
    {
        Storage::fake('public');

        $creator = User::where('email', 'creator@flipplay.id')->firstOrFail();
        $inception = Media::where('title', 'Inception')->firstOrFail();
        $headers = $this->jwtHeaderFor($creator);

        // 1. Tipe file tidak valid (PDF bukan gambar) -> 422
        $invalidTypeResponse = $this->withHeaders($headers)
            ->post("/api/creator/media/{$inception->id}/thumbnail", [
                'thumbnail' => UploadedFile::fake()->create('dokumen.pdf', 200, 'application/pdf'),
            ], ['Accept' => 'application/json']);

        $invalidTypeResponse->assertStatus(422)
            ->assertJsonValidationErrors(['thumbnail']);

        // 2. Ukuran file melebihi batas 2MB (3000 KB) -> 422
        $oversizedResponse = $this->withHeaders($headers)
            ->post("/api/creator/media/{$inception->id}/thumbnail", [
                'thumbnail' => UploadedFile::fake()->image('huge-cover.jpg')->size(3000),
            ], ['Accept' => 'application/json']);

        $oversizedResponse->assertStatus(422)
            ->assertJsonValidationErrors(['thumbnail']);
    }

    // =========================================================================
    // E. VALIDASI MODUL 4 & KOLEKSI PENGGUNA DENGAN JWT
    // =========================================================================

    public function test_creator_validation_rejects_empty_and_duplicate_title(): void
    {
        $creator = User::where('email', 'creator@flipplay.id')->firstOrFail();
        $headers = $this->jwtHeaderFor($creator);

        $this->withHeaders($headers)
            ->postJson('/api/creator/media', [
                'title' => '',
                'type' => 'movie',
                'genre' => 'Action',
                'duration' => 120,
                'release_year' => 2024,
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['title']);

        $this->withHeaders($headers)
            ->postJson('/api/creator/media', [
                'title' => 'Inception',
                'type' => 'movie',
                'genre' => 'Sci-Fi',
                'duration' => 148,
                'release_year' => 2010,
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['title']);
    }

    public function test_authenticated_user_can_manage_personal_collection(): void
    {
        $user = User::where('email', 'ahmad.fadillah@flipplay.id')->firstOrFail();
        $headers = $this->jwtHeaderFor($user);
        $interstellar = Media::where('title', 'Interstellar')->firstOrFail();

        // Lihat koleksi
        $this->withHeaders($headers)
            ->getJson('/api/my-collection')
            ->assertStatus(200)
            ->assertJsonFragment(['title' => 'Inception']);

        // Tambah ke koleksi
        $this->withHeaders($headers)
            ->postJson('/api/my-collection', ['media_id' => $interstellar->id])
            ->assertStatus(200)
            ->assertJson(['message' => 'Media berhasil ditambahkan ke koleksi pengguna.']);

        // Tolak duplikat ke koleksi yang sama -> 422
        $this->withHeaders($headers)
            ->postJson('/api/my-collection', ['media_id' => $interstellar->id])
            ->assertStatus(422);

        // Hapus dari koleksi
        $this->withHeaders($headers)
            ->deleteJson("/api/my-collection/{$interstellar->id}")
            ->assertStatus(200);
    }

    public function test_cors_headers_are_returned_for_cross_origin_requests(): void
    {
        $response = $this->withHeaders([
            'Origin' => 'http://localhost:5173',
            'Access-Control-Request-Method' => 'GET',
        ])->options('/api/media');

        $response->assertStatus(204)
            ->assertHeader('Access-Control-Allow-Origin');
    }

    public function test_health_endpoint_returns_ok(): void
    {
        $this->getJson('/api/health')
            ->assertStatus(200)
            ->assertJson([
                'status' => 'ok',
                'service' => 'FlipPlay REST API',
            ]);
    }
}
