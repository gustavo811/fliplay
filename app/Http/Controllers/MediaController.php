<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMediaRequest;
use App\Http\Requests\UploadMediaThumbnailRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Arr;

class MediaController extends Controller
{
    /**
     * ============================================================================
     * [PENANDA PENILAIAN - POIN 1: CRUD API LENGKAP] -> 1. METHOD INDEX (PUBLIC)
     * STATUS CODE: 200 OK
     * ============================================================================
     * Menampilkan daftar seluruh media yang tersedia di FlipPlay.
     * Mendukung query filter pencarian judul (?title=... atau ?search=...)
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Media::query();

        if ($search = $request->query('title') ?? $request->query('search')) {
            $query->where('title', 'like', "%{$search}%");
        }

        if ($genre = $request->query('genre')) {
            $query->where('genre', 'like', "%{$genre}%");
        }

        if ($type = $request->query('type')) {
            $query->where('type', $type);
        }

        $media = $query->with('creator')->orderByDesc('id')->paginate(15)->withQueryString();

        return MediaResource::collection($media);
    }

    /**
     * ============================================================================
     * [PENANDA PENILAIAN - POIN 1: CRUD API LENGKAP] -> 2. METHOD STORE (PROTECTED)
     * STATUS CODE: 201 Created
     * ============================================================================
     * Menambahkan media baru ke dalam sistem FlipPlay (khusus role 'creator').
     */
    public function store(StoreMediaRequest $request): JsonResponse
    {
        $data = Arr::except($request->validated(), ['thumbnail']);
        $data['creator_id'] = auth('api')->id();

        $media = new Media($data);

        if ($request->hasFile('thumbnail')) {
            $media->replaceThumbnail($request->file('thumbnail'));
        }

        $media->save();

        return (new MediaResource($media->load('creator')))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * ============================================================================
     * [PENANDA PENILAIAN - POIN 1: CRUD API LENGKAP] -> 3. METHOD SHOW (PUBLIC)
     * [PENANDA PENILAIAN - POIN 2: ELOQUENT RELATIONSHIP - EAGER LOADING]
     * STATUS CODE: 200 OK
     * ============================================================================
     * Menampilkan informasi detail satu media beserta relasi creator dan users.
     */
    public function show(Media $media): MediaResource
    {
        return new MediaResource($media->load(['creator', 'users']));
    }

    /**
     * ============================================================================
     * [PENANDA PENILAIAN - POIN 1: CRUD API LENGKAP] -> 4. METHOD UPDATE (PROTECTED)
     * STATUS CODE: 200 OK
     * ============================================================================
     * Memperbarui atribut data media (khusus role 'creator').
     */
    public function update(StoreMediaRequest $request, Media $media): MediaResource
    {
        $data = Arr::except($request->validated(), ['thumbnail']);
        $media->fill($data);

        if ($request->hasFile('thumbnail')) {
            $media->replaceThumbnail($request->file('thumbnail'));
        }

        $media->save();

        return new MediaResource($media->load('creator'));
    }

    /**
     * ============================================================================
     * [PENANDA PENILAIAN - POIN 1: CRUD API LENGKAP] -> 5. METHOD DESTROY (PROTECTED)
     * STATUS CODE: 200 OK
     * ============================================================================
     * Menghapus data media beserta aset gambarnya dari sistem FlipPlay.
     */
    public function destroy(Media $media): JsonResponse
    {
        $media->deleteThumbnailFile();
        $media->delete();

        return response()->json([
            'message' => 'Media berhasil dihapus dari sistem FlipPlay',
        ], 200);
    }

    /**
     * Mengunggah file thumbnail untuk resource media tertentu (khusus role 'creator').
     */
    public function uploadThumbnail(UploadMediaThumbnailRequest $request, Media $media): JsonResponse
    {
        $media->replaceThumbnail($request->file('thumbnail'));
        $media->save();

        return response()->json([
            'message' => 'Thumbnail media berhasil diunggah.',
            'thumbnail_url' => url('storage/' . $media->thumbnail_path),
            'data' => new MediaResource($media->load('creator')),
        ], 200);
    }
}
