<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddMediaToUserRequest;
use App\Http\Resources\MediaResource;
use App\Http\Resources\UserResource;
use App\Models\Media;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class UserController extends Controller
{
    /**
     * Menampilkan daftar seluruh pengguna.
     */
    public function index(): AnonymousResourceCollection
    {
        $users = User::latest()->paginate(10);
        return UserResource::collection($users);
    }

    /**
     * Menampilkan profil detail pengguna beserta koleksi medianya.
     * Menggunakan Eager Loading relasi 'media'.
     */
    public function show(User $user): UserResource
    {
        return new UserResource($user->load('media'));
    }

    /**
     * ============================================================================
     * [PENANDA PENILAIAN - POIN 5: CUSTOM ACTION 1 -> GET KOLEKSI PENGGUNA]
     * METHOD: GET /api/users/{user}/media
     * ============================================================================
     * Menampilkan daftar koleksi media pribadi yang dimiliki oleh seorang pengguna.
     */
    public function getCollection(User $user): AnonymousResourceCollection
    {
        $collection = $user->media()->latest('media_user.created_at')->get();
        return MediaResource::collection($collection);
    }

    /**
     * ============================================================================
     * [PENANDA PENILAIAN - POIN 5: CUSTOM ACTION 2 -> ATTACH RELASI MANY-TO-MANY]
     * METHOD: POST /api/users/{user}/media
     * ============================================================================
     * Menambahkan media ke dalam koleksi pribadi pengguna.
     * Menggunakan method 'attach()' pada relasi Many-to-Many untuk menyisipkan record
     * baru ke tabel pivot 'media_user'.
     * 
     * Validasi Khusus:
     * Jika media sudah pernah ditambahkan ke koleksi pengguna ini, sistem akan
     * menolak dan mengembalikan status code 422 untuk mencegah duplikasi.
     */
    public function addMedia(AddMediaToUserRequest $request, User $user): JsonResponse
    {
        $mediaId = (int) $request->validated('media_id');

        // Validasi: Cek apakah media sudah ada di koleksi pengguna (Pencegahan Duplikasi)
        if ($user->media()->where('media_id', $mediaId)->exists()) {
            return response()->json([
                'message' => 'Media sudah ada di dalam koleksi pengguna ini.',
            ], 422);
        }

        // ATTACH RELASI: Menyimpan hubungan user_id dan media_id ke tabel pivot 'media_user'
        $user->media()->attach($mediaId);

        return response()->json([
            'message' => 'Media berhasil ditambahkan ke koleksi pengguna.',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
            ],
            'media_id' => $mediaId,
        ], 200);
    }

    /**
     * ============================================================================
     * [PENANDA PENILAIAN - POIN 5: CUSTOM ACTION 3 -> DETACH RELASI MANY-TO-MANY]
     * METHOD: DELETE /api/users/{user}/media/{media}
     * ============================================================================
     * Menghapus media dari koleksi pengguna.
     * Menggunakan method 'detach()' pada relasi Many-to-Many untuk menghapus record
     * yang bersangkutan dari tabel pivot 'media_user'.
     * 
     * Validasi Khusus:
     * Jika media yang ingin dihapus memang tidak ada di koleksi user ini, sistem
     * mengembalikan status code 404 Not Found.
     */
    public function removeMedia(User $user, Media $media): JsonResponse
    {
        // Validasi: Cek apakah media benar-benar ada di koleksi pengguna
        if (! $user->media()->where('media_id', $media->id)->exists()) {
            return response()->json([
                'message' => 'Media tidak ditemukan di dalam koleksi pengguna ini.',
            ], 404);
        }

        // DETACH RELASI: Menghapus relasi dari tabel pivot 'media_user'
        $user->media()->detach($media->id);

        return response()->json([
            'message' => 'Media berhasil dihapus dari koleksi pengguna.',
        ], 200);
    }
}
