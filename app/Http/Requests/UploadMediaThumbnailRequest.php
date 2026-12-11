<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi khusus unggah file gambar (thumbnail/cover media).
 * Memastikan tipe file hanya gambar yang diizinkan (jpg, jpeg, png, webp)
 * dan ukuran maksimal 2MB (2048 KB).
 */
class UploadMediaThumbnailRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'thumbnail' => [
                'required',
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048', // Maksimal 2 MB
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'thumbnail.required' => 'File thumbnail wajib diunggah.',
            'thumbnail.file' => 'Input thumbnail harus berupa file.',
            'thumbnail.image' => 'File thumbnail harus berupa gambar.',
            'thumbnail.mimes' => 'Format file thumbnail hanya diperbolehkan: jpg, jpeg, png, atau webp.',
            'thumbnail.max' => 'Ukuran file thumbnail maksimal 2 MB (2048 KB).',
        ];
    }
}
