<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     * Mengembalikan data pengguna dan relasi koleksi media saat di-load (whenLoaded).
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

            // Menampilkan koleksi media pengguna saat relasi 'media' di-load
            'media_collection' => $this->whenLoaded('media', function () {
                return MediaResource::collection($this->media);
            }),
        ];
    }
}
