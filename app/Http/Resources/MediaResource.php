<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MediaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     * Mengembalikan data media secara konsisten serta relasi pengguna saat di-load (whenLoaded).
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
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
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),

            // Menampilkan daftar pengguna yang menyimpan media ini jika relasi 'users' di-load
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
