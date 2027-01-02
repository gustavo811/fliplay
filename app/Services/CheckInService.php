<?php

namespace App\Services;

use App\Models\CheckIn;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\UniqueConstraintViolationException;

/**
 * Service pengelola Check-in Harian dan perhitungan Daily Streak FlipPlay.
 * Seluruh tanggal ditentukan oleh backend menggunakan zona waktu WIB (Asia/Jakarta).
 */
class CheckInService
{
    public const TIMEZONE = 'Asia/Jakarta';

    /**
     * Mengambil waktu hari ini (00:00:00) berdasarkan zona waktu WIB (Asia/Jakarta).
     */
    public function todayWib(): CarbonImmutable
    {
        return CarbonImmutable::now(self::TIMEZONE)->startOfDay();
    }

    /**
     * Menghitung status check-in hari ini dan jumlah streak beruntun milik pengguna.
     *
     * Aturan Bisnis:
     * - Jika hari ini sudah check-in: streak dihitung mundur mulai dari hari ini.
     * - Jika hari ini belum check-in tetapi kemarin sudah: streak terakhir (s/d kemarin) ditampilkan.
     * - Jika kemarin dan hari ini tidak ada check-in: streak bernilai 0.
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

        // Ambil seluruh tanggal check-in milik user dan normalisasi menjadi Y-m-d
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

        if ($checkedInToday) {
            $cursor = $today;
        } elseif (isset($dateMap[$yesterdayStr])) {
            $cursor = $today->subDay();
        }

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
     * Mencatat check-in untuk hari ini (WIB) milik pengguna yang sedang terautentikasi.
     * Menolak check-in kedua pada hari kalender yang sama.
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
