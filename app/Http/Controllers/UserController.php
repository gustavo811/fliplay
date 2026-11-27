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
     */
    public function show(User $user): UserResource
    {
        return new UserResource($user->load('media'));
    }

    /**
     * CUSTOM ACTION: Menampilkan koleksi media yang dimiliki seorang pengguna.
     */
    public function getCollection(User $user): AnonymousResourceCollection
    {
        $collection = $user->media()->latest('media_user.created_at')->get();
        return MediaResource::collection($collection);
    }

    /**
     * CUSTOM ACTION: Menambahkan media ke dalam koleksi pribadi pengguna.
     * Mengubah relasi antartabel many-to-many pada tabel pivot 'media_user'.
     */
    public function addMedia(AddMediaToUserRequest $request, User $user): JsonResponse
    {
        $mediaId = (int) $request->validated('media_id');

        // Validasi: Cek apakah media sudah pernah ditambahkan ke koleksi
        if ($user->media()->where('media_id', $mediaId)->exists()) {
            return response()->json([
                'message' => 'Media sudah ada di dalam koleksi pengguna ini.',
            ], 422);
        }

        // Hubungkan media ke koleksi pengguna via pivot table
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
     * CUSTOM ACTION: Menghapus media dari koleksi pengguna.
     */
    public function removeMedia(User $user, Media $media): JsonResponse
    {
        // Validasi: Cek apakah media benar-benar ada di koleksi pengguna
        if (! $user->media()->where('media_id', $media->id)->exists()) {
            return response()->json([
                'message' => 'Media tidak ditemukan di dalam koleksi pengguna ini.',
            ], 404);
        }

        // Lepaskan relasi pada pivot table
        $user->media()->detach($media->id);

        return response()->json([
            'message' => 'Media berhasil dihapus dari koleksi pengguna.',
        ], 200);
    }
}
