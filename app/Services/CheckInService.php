<?php

namespace App\Services;

use App\Models\CheckIn;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\UniqueConstraintViolationException;

/**
 * ============================================================================
 * [PENANDA D2 - LOGIKA BISNIS: TANGGAL WIB & PERHITUNGAN DAILY STREAK]
 * ============================================================================
 * Service ini menangani seluruh aturan bisnis fitur Check-in:
 * 1. Penentuan tanggal oleh backend menggunakan waktu WIB (Asia/Jakarta).
 * 2. Perhitungan streak harian secara dinamis dari tabel 'check_ins' sehingga
 *    penambahan/pengubahan data hari sebelumnya langsung di DB akan terbaca akurat.
 * 3. Penolakan check-in kedua pada hari kalender yang sama.
 */
class CheckInService
{
    public const TIMEZONE = 'Asia/Jakarta';

    /**
     * [ATURAN BISNIS 2] Tanggal check-in ditentukan oleh backend berdasarkan
     * zona waktu WIB (Asia/Jakarta), bukan dari input frontend.
     */
    public function todayWib(): CarbonImmutable
    {
        return CarbonImmutable::now(self::TIMEZONE)->startOfDay();
    }

    /**
     * [KEBUTUHAN FITUR 2 & 3] Mengambil status hari ini dan jumlah streak beruntun.
     *
     * [ATURAN BISNIS 3 & 4]:
     * - Jika hari ini SUDAH check-in: hitung streak beruntun mundur mulai hari ini
     *   (bertambah 1 jika kemarin juga check-in; jika tidak, mulai dari 1).
     * - Jika hari ini BELUM check-in, tetapi KEMARIN sudah: tampilkan streak terakhir s/d kemarin.
     * - Jika KEMARIN dan HARI INI tidak ada check-in: streak bernilai 0.
     *
     * @return array{
     *     today_date: string,
     *     timezone: string,
     *     checked_in_today: bool,
     *     streak: int,
     *     last_check_in_date: string|null
     * }
     */
    public function getStatus(User $user): array
    {
        $today = $this->todayWib();
        $todayStr = $today->toDateString();
        $yesterdayStr = $today->subDay()->toDateString();

        // Ambil seluruh tanggal check-in milik user saja (Aturan Bisnis 5: isolasi data per user)
        // Normalisasi ke format 'Y-m-d' agar kompatibel dengan insert manual di SQLite/SQL
        $dates = CheckIn::query()
            ->where('user_id', $user->id)
            ->orderByDesc('check_in_date')
            ->pluck('check_in_date')
            ->map(fn ($date) => substr((string) $date, 0, 10))
            ->filter(fn (string $date) => $date <= $todayStr)
            ->unique()
            ->values();

        $dateMap = array_flip($dates->all());
        $checkedInToday = isset($dateMap[$todayStr]);

        $streak = 0;
        $cursor = null;

        // Tentukan titik awal penghitungan streak sesuai Aturan Bisnis 3 & 4
        if ($checkedInToday) {
            $cursor = $today;
        } elseif (isset($dateMap[$yesterdayStr])) {
            $cursor = $today->subDay();
        }

        // Hitung berapa hari berturut-turut mundur tanpa terputus
        while ($cursor !== null && isset($dateMap[$cursor->toDateString()])) {
            $streak++;
            $cursor = $cursor->subDay();
        }

        return [
            'today_date' => $todayStr,
            'timezone' => self::TIMEZONE,
            'checked_in_today' => $checkedInToday,
            'streak' => $streak,
            'last_check_in_date' => $dates->first(),
        ];
    }

    /**
     * [KEBUTUHAN FITUR 1 & ATURAN BISNIS 1] Mencatat check-in untuk hari ini (WIB).
     * Menolak check-in kedua pada hari kalender yang sama (already_checked_in = true).
     *
     * @return array{
     *     already_checked_in: bool,
     *     check_in: CheckIn|null,
     *     status: array<string, mixed>
     * }
     */
    public function checkInToday(User $user): array
    {
        $todayStr = $this->todayWib()->toDateString();

        // Cek apakah user sudah check-in pada tanggal WIB hari ini
        $alreadyExists = CheckIn::query()
            ->where('user_id', $user->id)
            ->whereDate('check_in_date', $todayStr)
            ->exists();

        if ($alreadyExists) {
            return [
                'already_checked_in' => true,
                'check_in' => null,
                'status' => $this->getStatus($user),
            ];
        }

        try {
            $checkIn = CheckIn::create([
                'user_id' => $user->id,
                'check_in_date' => $todayStr,
            ]);
        } catch (UniqueConstraintViolationException) {
            // Pengaman tambahan apabila terjadi request bersamaan (race condition)
            return [
                'already_checked_in' => true,
                'check_in' => null,
                'status' => $this->getStatus($user),
            ];
        }

        return [
            'already_checked_in' => false,
            'check_in' => $checkIn,
            'status' => $this->getStatus($user),
        ];
    }
}
