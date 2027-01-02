<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * ============================================================================
 * [PENANDA D2 - KETENTUAN TEKNIS 2: MODEL CHECK-IN & RELASI KE PENGGUNA]
 * ============================================================================
 * Merepresentasikan 1 baris data kunjungan harian pada tabel 'check_ins'.
 * Setiap CheckIn terhubung dengan satu User (belongsTo).
 */
class CheckIn extends Model
{
    use HasFactory;

    /**
     * Kolom yang dapat diisi saat mencatat check-in baru:
     * - user_id       : ID pengguna pemilik check-in.
     * - check_in_date : Tanggal kalender WIB ('Y-m-d') dari backend.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'check_in_date',
    ];

    /**
     * Relasi BelongsTo: Setiap catatan check-in dimiliki oleh satu pengguna (User).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
