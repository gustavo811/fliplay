<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Identifier unik yang disimpan di claim 'sub' JWT.
     */
    public function getJWTIdentifier(): mixed
    {
        return $this->getKey();
    }

    /**
     * Custom claims tambahan yang disematkan pada payload JWT.
     *
     * @return array<string, mixed>
     */
    public function getJWTCustomClaims(): array
    {
        return [
            'role' => $this->role,
            'name' => $this->name,
        ];
    }

    /**
     * Helper untuk mengecek apakah pengguna memiliki role 'creator'.
     */
    public function isCreator(): bool
    {
        return $this->role === 'creator';
    }

    /**
     * ============================================================================
     * [PENANDA PENILAIAN - POIN 2: ELOQUENT RELATIONSHIP -> RELASI ANTAR ENTITAS]
     * RELASI: belongsToMany (Many-to-Many)
     * ============================================================================
     * Satu pengguna dapat memiliki banyak koleksi media pribadi
     * melalui tabel perantara (pivot table) 'media_user'.
     */
    public function media(): BelongsToMany
    {
        return $this->belongsToMany(Media::class, 'media_user')->withTimestamps();
    }

    /**
     * Relasi One-to-Many: Konten media yang dipublikasikan oleh creator melalui Creator Studio.
     */
    public function createdMedia(): HasMany
    {
        return $this->hasMany(Media::class, 'creator_id');
    }

    /**
     * ========================================================================
     * [PENANDA D2 - KETENTUAN TEKNIS 2: RELASI USER -> CHECK-INS]
     * ========================================================================
     * Relasi One-to-Many: Satu pengguna dapat memiliki banyak catatan
     * check-in harian di tabel 'check_ins'.
     */
    public function checkIns(): HasMany
    {
        return $this->hasMany(CheckIn::class);
    }
}
