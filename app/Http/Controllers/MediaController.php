<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MediaController extends Controller
{
    /**
     * Menampilkan daftar seluruh media yang tersedia di FlipPlay.
     * Mendukung filter pencarian berdasarkan judul (misal: ?title=Inception atau ?search=Inception)
     * dan filter genre (misal: ?genre=Sci-Fi).
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Media::query();

        // Fitur pencarian berdasarkan judul
        if ($search = $request->query('title') ?? $request->query('search')) {
            $query->where('title', 'like', "%{$search}%");
        }

        // Fitur filter berdasarkan genre (opsional)
        if ($genre = $request->query('genre')) {
            $query->where('genre', 'like', "%{$genre}%");
        }

        // Fitur filter berdasarkan tipe (movie / music)
        if ($type = $request->query('type')) {
            $query->where('type', $type);
        }

        $media = $query->latest()->paginate(15)->withQueryString();

        return MediaResource::collection($media);
    }

    /**
     * Menambahkan media baru ke dalam sistem.
     * Menggunakan Form Request Validation (StoreMediaRequest).
     */
    public function store(StoreMediaRequest $request): JsonResponse
    {
        $media = Media::create($request->validated());

        return (new MediaResource($media))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Menampilkan informasi detail satu media beserta pengguna yang memasukkannya ke koleksi.
     * Menggunakan Route Model Binding dan Eager Loading relasi 'users'.
     */
    public function show(Media $media): MediaResource
    {
        return new MediaResource($media->load('users'));
    }

    /**
     * Memperbarui data media yang sudah ada (mendukung PUT/PATCH).
     */
    public function update(StoreMediaRequest $request, Media $media): MediaResource
    {
        $media->update($request->validated());

        return new MediaResource($media);
    }

    /**
     * Menghapus media dari sistem.
     */
    public function destroy(Media $media): JsonResponse
    {
        $media->delete();

        return response()->json([
            'message' => 'Media berhasil dihapus dari sistem FlipPlay',
        ], 200);
    }
}
