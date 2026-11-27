<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
     * Mendukung validasi untuk metode POST (wajib) dan PATCH (opsional/sometimes).
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $isPatch = $this->isMethod('PATCH');
        $mediaId = $this->route('media')?->id;

        return [
            'title' => [
                $isPatch ? 'sometimes' : 'required',
                'string',
                'max:255',
                Rule::unique('media', 'title')->ignore($mediaId),
            ],
            'type' => [
                $isPatch ? 'sometimes' : 'required',
                'string',
                Rule::in(['movie', 'music']),
            ],
            'genre' => [
                $isPatch ? 'sometimes' : 'required',
                'string',
                'max:100',
            ],
            'duration' => [
                $isPatch ? 'sometimes' : 'required',
                'integer',
                'min:1',
            ],
            'release_year' => [
                $isPatch ? 'sometimes' : 'required',
                'integer',
                'min:1900',
                'max:' . (date('Y') + 5),
            ],
            'director' => ['nullable', 'string', 'max:255'],
            'resolution' => ['nullable', 'string', 'max:50'],
            'artist' => ['nullable', 'string', 'max:255'],
            'album' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * Custom message validasi dalam bahasa Indonesia.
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
