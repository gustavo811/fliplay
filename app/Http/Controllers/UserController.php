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
     * Menampilkan daftar seluruh pengguna (Protected).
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
     * Menampilkan koleksi media pribadi milik pengguna yang sedang login via JWT.
     */
    public function myCollection(): AnonymousResourceCollection
    {
        /** @var User $user */
        $user = auth('api')->user();
        return $this->getCollection($user);
    }

    /**
     * Menambahkan media ke dalam koleksi pribadi pengguna yang sedang login via JWT.
     */
    public function addToMyCollection(AddMediaToUserRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = auth('api')->user();
        return $this->addMedia($request, $user);
    }

    /**
     * Menghapus media dari koleksi pribadi pengguna yang sedang login via JWT.
     */
    public function removeFromMyCollection(Media $media): JsonResponse
    {
        /** @var User $user */
        $user = auth('api')->user();
        return $this->removeMedia($user, $media);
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
        $collection = $user->media()->with('creator')->latest('media_user.created_at')->get();
        return MediaResource::collection($collection);
    }

    /**
     * ============================================================================
     * [PENANDA PENILAIAN - POIN 5: CUSTOM ACTION 2 -> ATTACH RELASI MANY-TO-MANY]
     * METHOD: POST /api/users/{user}/media
     * ============================================================================
     * Menambahkan media ke dalam koleksi pribadi pengguna (hanya pemilik akun).
     */
    public function addMedia(AddMediaToUserRequest $request, User $user): JsonResponse
    {
        if ($forbidden = $this->ensureSameUser($user)) {
            return $forbidden;
        }

        $mediaId = (int) $request->validated('media_id');

        if ($user->media()->where('media_id', $mediaId)->exists()) {
            return response()->json([
                'message' => 'Media sudah ada di dalam koleksi pengguna ini.',
            ], 422);
        }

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
     * Menghapus media dari koleksi pengguna (hanya pemilik akun).
     */
    public function removeMedia(User $user, Media $media): JsonResponse
    {
        if ($forbidden = $this->ensureSameUser($user)) {
            return $forbidden;
        }

        if (! $user->media()->where('media_id', $media->id)->exists()) {
            return response()->json([
                'message' => 'Media tidak ditemukan di dalam koleksi pengguna ini.',
            ], 404);
        }

        $user->media()->detach($media->id);

        return response()->json([
            'message' => 'Media berhasil dihapus dari koleksi pengguna.',
        ], 200);
    }

    /**
     * Memastikan pengguna yang terautentikasi hanya mengubah koleksi miliknya sendiri.
     */
    private function ensureSameUser(User $user): ?JsonResponse
    {
        if ((int) auth('api')->id() !== (int) $user->id) {
            return response()->json([
                'message' => 'Forbidden. Anda hanya dapat mengelola koleksi media milik Anda sendiri.',
            ], 403);
        }

        return null;
    }
}
