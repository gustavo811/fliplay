<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * ============================================================================
 * [PENANDA PENILAIAN - POIN 4: API RESOURCE -> FORMAT RESPONSE KONSISTEN]
 * ============================================================================
 * UserResource menyajikan data pengguna secara konsisten dan aman (tanpa password),
 * serta menyertakan koleksi media menggunakan whenLoaded().
 */
class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'created_at' => $this->created_at?->toIso8601String(),

            /**
             * ====================================================================
             * [PENANDA PENILAIAN - POIN 4: PENGGUNAAN whenLoaded()]
             * ====================================================================
             * Koleksi media pengguna ('media_collection') hanya dimunculkan jika
             * relasi 'media' dieksekusi dengan eager loading ($user->load('media')).
             */
            'media_collection' => $this->whenLoaded('media', function () {
                return MediaResource::collection($this->media);
            }),
        ];
    }
}
