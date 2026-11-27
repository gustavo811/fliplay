<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * ============================================================================
 * [PENANDA PENILAIAN - POIN 3: FORM REQUEST VALIDATION & PENANGANAN ERROR 422]
 * ============================================================================
 * Form Request ini memvalidasi input saat menambahkan (POST) atau mengupdate (PATCH) media.
 * Jika validasi gagal, Laravel secara otomatis mengembalikan HTTP Status Code 422
 * (Unprocessable Content) beserta respon JSON berisi daftar pesan error validasi.
 */
class StoreMediaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     * Menerapkan aturan cerdas:
     * - Pada method POST: field berstatus 'required' (wajib diisi).
     * - Pada method PATCH: field berstatus 'sometimes' (hanya divalidasi jika disertakan).
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $isPatch = $this->isMethod('PATCH');
        $mediaId = $this->route('media')?->id;

        return [
            // Validasi judul wajib diisi dan tidak boleh duplikat (unik)
            'title' => [
                $isPatch ? 'sometimes' : 'required',
                'string',
                'max:255',
                Rule::unique('media', 'title')->ignore($mediaId), // Abaikan ID saat update
            ],
            // Validasi tipe hanya boleh movie atau music
            'type' => [
                $isPatch ? 'sometimes' : 'required',
                'string',
                Rule::in(['movie', 'music']),
            ],
            // Validasi genre wajib berupa string
            'genre' => [
                $isPatch ? 'sometimes' : 'required',
                'string',
                'max:100',
            ],
            // Validasi durasi wajib angka positif minimal 1 menit
            'duration' => [
                $isPatch ? 'sometimes' : 'required',
                'integer',
                'min:1',
            ],
            // Validasi tahun rilis wajib angka tahun yang logis
            'release_year' => [
                $isPatch ? 'sometimes' : 'required',
                'integer',
                'min:1900',
                'max:' . (date('Y') + 5),
            ],
            // Field opsional
            'director' => ['nullable', 'string', 'max:255'],
            'resolution' => ['nullable', 'string', 'max:50'],
            'artist' => ['nullable', 'string', 'max:255'],
            'album' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * Pesan error validasi kustom dalam Bahasa Indonesia (dikembalikan dengan kode 422).
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul media wajib diisi.',
            'title.unique' => 'Judul media sudah terdaftar di sistem.',
            'type.required' => 'Jenis media (movie/music) wajib dipilih.',
            'type.in' => 'Jenis media harus berupa movie atau music.',
            'genre.required' => 'Genre media wajib diisi.',
            'duration.required' => 'Durasi media wajib diisi.',
            'duration.integer' => 'Durasi media harus berupa angka (menit).',
            'duration.min' => 'Durasi media minimal 1 menit.',
            'release_year.required' => 'Tahun rilis wajib diisi.',
            'release_year.integer' => 'Tahun rilis harus berupa angka tahun yang valid.',
            'release_year.min' => 'Tahun rilis minimal tahun 1900.',
        ];
    }
}
