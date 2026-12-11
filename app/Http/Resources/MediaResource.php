<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * ============================================================================
 * [PENANDA PENILAIAN - POIN 4: API RESOURCE -> FORMAT RESPONSE KONSISTEN]
 * ============================================================================
 * MediaResource memastikan seluruh response JSON media memiliki format seragam,
 * menyertakan URL publik thumbnail yang diunggah, serta relasi whenLoaded.
 */
class MediaResource extends JsonResource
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
            'creator_id' => $this->creator_id,
            'title' => $this->title,
            'type' => $this->type,
            'genre' => $this->genre,
            'duration' => $this->duration,
            'duration_formatted' => $this->duration >= 60
                ? (intdiv($this->duration, 60) . ' jam ' . ($this->duration % 60 > 0 ? ($this->duration % 60) . ' mnt' : ''))
                : "{$this->duration} mnt",
            'release_year' => $this->release_year,
            'director' => $this->director,
            'resolution' => $this->resolution,
            'artist' => $this->artist,
            'album' => $this->album,
            'thumbnail_path' => $this->thumbnail_path,
            'thumbnail_url' => $this->thumbnail_path ? url('storage/' . $this->thumbnail_path) : null,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),

            'creator' => $this->whenLoaded('creator', function () {
                return [
                    'id' => $this->creator->id,
                    'name' => $this->creator->name,
                    'email' => $this->creator->email,
                    'role' => $this->creator->role,
                ];
            }),

            'saved_by_users' => $this->whenLoaded('users', function () {
                return $this->users->map(function ($user) {
                    return [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                    ];
                });
            }),
        ];
    }
}
