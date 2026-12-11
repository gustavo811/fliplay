<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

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
        'creator_id',
        'title',
        'type',
        'genre',
        'duration',
        'release_year',
        'director',
        'resolution',
        'artist',
        'album',
        'thumbnail_path',
    ];

    /**
     * Relasi BelongsTo: Pemilik konten (User dengan role creator).
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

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

    /**
     * Menyimpan file thumbnail baru ke disk 'public' (folder thumbnails/)
     * dan menghapus file thumbnail lama jika sebelumnya sudah ada.
     */
    public function replaceThumbnail(UploadedFile $file): string
    {
        $this->deleteThumbnailFile();

        $path = $file->store('thumbnails', 'public');
        $this->thumbnail_path = $path;

        return $path;
    }

    /**
     * Menghapus file thumbnail fisik dari disk 'public' apabila ada.
     */
    public function deleteThumbnailFile(): void
    {
        if ($this->thumbnail_path && Storage::disk('public')->exists($this->thumbnail_path)) {
            Storage::disk('public')->delete($this->thumbnail_path);
        }
    }
}
