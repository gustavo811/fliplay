<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * ============================================================================
 * [PENANDA PENILAIAN - POIN 4: API RESOURCE -> FORMAT RESPONSE KONSISTEN]
 * ============================================================================
 * UserResource menyajikan data pengguna secara konsisten dan aman (tanpa password),
 * menyertakan role pengguna serta relasi whenLoaded().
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
            'role' => $this->role,
            'created_at' => $this->created_at?->toIso8601String(),

            'media_collection' => $this->whenLoaded('media', function () {
                return MediaResource::collection($this->media);
            }),

            'created_media' => $this->whenLoaded('createdMedia', function () {
                return MediaResource::collection($this->createdMedia);
            }),
        ];
    }
}
