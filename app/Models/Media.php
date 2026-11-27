<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Media extends Model
{
    use HasFactory;

    /**
     * Nama tabel di database
     *
     * @var string
     */
    protected $table = 'media';

    /**
     * Kolom yang dapat diisi secara mass assignment.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'type',
        'genre',
        'duration',
        'release_year',
        'director',
        'resolution',
        'artist',
        'album',
    ];

    /**
     * ============================================================================
     * [PENANDA PENILAIAN - POIN 2: ELOQUENT RELATIONSHIP -> RELASI ANTAR ENTITAS]
     * RELASI: belongsToMany (Many-to-Many)
     * ============================================================================
     * Satu media dapat disimpan/dikoleksi oleh banyak Pengguna (User)
     * melalui tabel perantara (pivot table) 'media_user'.
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'media_user')->withTimestamps();
    }
}
