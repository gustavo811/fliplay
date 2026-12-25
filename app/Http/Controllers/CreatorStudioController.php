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

/**
 * Controller Creator Studio (Protected - Khusus Role 'creator').
 * Menyediakan operasi CRUD lengkap untuk konten milik creator yang sedang login
 * serta fitur unggah aset gambar (thumbnail) ke penyimpanan publik.
 */
class CreatorStudioController extends Controller
{
    /**
     * Menampilkan daftar seluruh konten media milik creator yang sedang login.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Media::where('creator_id', auth('api')->id());

        if ($search = $request->query('title') ?? $request->query('search')) {
            $query->where('title', 'like', "%{$search}%");
        }

        if ($type = $request->query('type')) {
            $query->where('type', $type);
        }

        $media = $query->with('creator')->orderByDesc('id')->paginate(15)->withQueryString();

        return MediaResource::collection($media);
    }

    /**
     * Membuat konten media baru melalui Creator Studio.
     * Mendukung unggah thumbnail opsional langsung dalam request (multipart/form-data).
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
     * Menampilkan detail satu konten milik creator.
     */
    public function show(Media $media): MediaResource|JsonResponse
    {
        if ($forbidden = $this->ensureOwnership($media)) {
            return $forbidden;
        }

        return new MediaResource($media->load(['creator', 'users']));
    }

    /**
     * Memperbarui konten milik creator (PUT/PATCH), termasuk mengganti thumbnail jika diunggah.
     */
    public function update(StoreMediaRequest $request, Media $media): MediaResource|JsonResponse
    {
        if ($forbidden = $this->ensureOwnership($media)) {
            return $forbidden;
        }

        $data = Arr::except($request->validated(), ['thumbnail']);
        $media->fill($data);

        if ($request->hasFile('thumbnail')) {
            $media->replaceThumbnail($request->file('thumbnail'));
        }

        $media->save();

        return new MediaResource($media->load('creator'));
    }

    /**
     * Menghapus konten milik creator beserta file thumbnail fisiknya.
     */
    public function destroy(Media $media): JsonResponse
    {
        if ($forbidden = $this->ensureOwnership($media)) {
            return $forbidden;
        }

        $media->deleteThumbnailFile();
        $media->delete();

        return response()->json([
            'message' => 'Konten media berhasil dihapus dari Creator Studio.',
        ], 200);
    }

    /**
     * Mengunggah atau memperbarui file gambar thumbnail untuk konten media milik creator.
     * File disimpan pada disk 'public' dan URL publiknya dikembalikan melalui MediaResource.
     */
    public function uploadThumbnail(UploadMediaThumbnailRequest $request, Media $media): JsonResponse
    {
        if ($forbidden = $this->ensureOwnership($media)) {
            return $forbidden;
        }

        $media->replaceThumbnail($request->file('thumbnail'));
        $media->save();

        return response()->json([
            'message' => 'Thumbnail media berhasil diunggah.',
            'thumbnail_url' => url('storage/' . $media->thumbnail_path),
            'data' => new MediaResource($media->load('creator')),
        ], 200);
    }

    /**
     * Memastikan creator hanya dapat mengakses/mengubah konten miliknya sendiri.
     */
    private function ensureOwnership(Media $media): ?JsonResponse
    {
        if ((int) $media->creator_id !== (int) auth('api')->id()) {
            return response()->json([
                'message' => 'Forbidden. Anda hanya dapat mengelola konten media milik Anda sendiri di Creator Studio.',
            ], 403);
        }

        return null;
    }
}
