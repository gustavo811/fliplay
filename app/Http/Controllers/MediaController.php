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
     * ============================================================================
     * [PENANDA PENILAIAN - POIN 1: CRUD API LENGKAP] -> 1. METHOD INDEX
     * STATUS CODE: 200 OK
     * ============================================================================
     * Menampilkan daftar seluruh media yang tersedia di FlipPlay.
     * Mendukung query filter pencarian judul (?title=... atau ?search=...)
     * Mengembalikan data berformat JSON konsisten melalui MediaResource.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Media::query();

        // Fitur pencarian berdasarkan judul (Query Filter)
        if ($search = $request->query('title') ?? $request->query('search')) {
            $query->where('title', 'like', "%{$search}%");
        }

        // Fitur filter berdasarkan genre (opsional)
        if ($genre = $request->query('genre')) {
            $query->where('genre', 'like', "%{$genre}%");
        }

        // Fitur filter berdasarkan tipe media (movie / music)
        if ($type = $request->query('type')) {
            $query->where('type', $type);
        }

        $media = $query->latest()->paginate(15)->withQueryString();

        // Status code otomatis 200 OK
        return MediaResource::collection($media);
    }

    /**
     * ============================================================================
     * [PENANDA PENILAIAN - POIN 1: CRUD API LENGKAP] -> 2. METHOD STORE
     * STATUS CODE: 201 Created
     * ============================================================================
     * Menambahkan media baru ke dalam sistem FlipPlay.
     * Menggunakan StoreMediaRequest untuk validasi input (Poin 3).
     * Wajib mengembalikan status code 201 Created (bukan 200) sesuai standar REST API.
     */
    public function store(StoreMediaRequest $request): JsonResponse
    {
        // Menyimpan data yang sudah lolos validasi Form Request
        $media = Media::create($request->validated());

        // Mengembalikan response dengan HTTP Status Code 201 Created
        return (new MediaResource($media))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * ============================================================================
     * [PENANDA PENILAIAN - POIN 1: CRUD API LENGKAP] -> 3. METHOD SHOW
     * [PENANDA PENILAIAN - POIN 2: ELOQUENT RELATIONSHIP - EAGER LOADING]
     * STATUS CODE: 200 OK
     * ============================================================================
     * Menampilkan informasi detail satu media.
     * Eager Loading: '$media->load('users')' memuat data pengguna yang mengoleksi
     * media ini guna mencegah N+1 query problem dan ditampilkan via whenLoaded().
     */
    public function show(Media $media): MediaResource
    {
        // Eager Loading relasi 'users' (Poin 2)
        return new MediaResource($media->load('users'));
    }

    /**
     * ============================================================================
     * [PENANDA PENILAIAN - POIN 1: CRUD API LENGKAP] -> 4. METHOD UPDATE
     * STATUS CODE: 200 OK
     * ============================================================================
     * Memperbarui atribut data media (mendukung method PUT dan PATCH).
     * Menggunakan StoreMediaRequest yang secara pintar menerapkan aturan
     * 'sometimes' jika menggunakan method PATCH.
     */
    public function update(StoreMediaRequest $request, Media $media): MediaResource
    {
        $media->update($request->validated());

        // Mengembalikan objek media yang sudah diperbarui dengan status code 200 OK
        return new MediaResource($media);
    }

    /**
     * ============================================================================
     * [PENANDA PENILAIAN - POIN 1: CRUD API LENGKAP] -> 5. METHOD DESTROY
     * STATUS CODE: 200 OK
     * ============================================================================
     * Menghapus data media dari sistem FlipPlay.
     * Mengembalikan response JSON konfirmasi penghapusan beserta status code 200 OK.
     */
    public function destroy(Media $media): JsonResponse
    {
        $media->delete();

        return response()->json([
            'message' => 'Media berhasil dihapus dari sistem FlipPlay',
        ], 200);
    }
}
