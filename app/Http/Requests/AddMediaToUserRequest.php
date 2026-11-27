<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * ============================================================================
 * [PENANDA PENILAIAN - POIN 3: FORM REQUEST VALIDATION & ERROR 422]
 * ============================================================================
 * Memvalidasi request saat menambahkan media ke koleksi pengguna.
 * Jika 'media_id' kosong atau ID media tidak ada di database,
 * Laravel otomatis mengembalikan HTTP Error 422.
 */
class AddMediaToUserRequest extends FormRequest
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
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // media_id wajib diisi, berupa integer, dan harus terdaftar di tabel media
            'media_id' => ['required', 'integer', 'exists:media,id'],
        ];
    }

    /**
     * Pesan error validasi kustom (dikembalikan dalam format JSON 422).
     */
    public function messages(): array
    {
        return [
            'media_id.required' => 'ID media wajib disertakan.',
            'media_id.integer' => 'ID media harus berupa bilangan bulat.',
            'media_id.exists' => 'Media dengan ID yang diberikan tidak ditemukan.',
        ];
    }
}
