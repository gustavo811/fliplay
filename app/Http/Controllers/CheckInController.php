<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\CheckInService;
use Illuminate\Http\JsonResponse;

/**
 * Controller Check-in Harian & Daily Streak Management (Protected - Auth JWT).
 * Identitas pengguna selalu diambil dari pengguna yang sedang terautentikasi
 * sehingga pengguna hanya dapat melihat dan melakukan check-in miliknya sendiri.
 */
class CheckInController extends Controller
{
    public function __construct(private readonly CheckInService $checkInService)
    {
    }

    /**
     * Menampilkan status check-in hari ini dan jumlah streak beruntun milik pengguna.
     * Endpoint: GET /api/check-in
     */
    public function status(): JsonResponse
    {
        /** @var User $user */
        $user = auth('api')->user();
        $status = $this->checkInService->getStatus($user);

        return response()->json([
            'data' => $status,
        ], 200);
    }

    /**
     * Melakukan check-in untuk hari ini berdasarkan tanggal backend (WIB / Asia/Jakarta).
     * Menolak check-in kedua pada hari kalender yang sama (HTTP 422).
     * Endpoint: POST /api/check-in
     */
    public function store(): JsonResponse
    {
        /** @var User $user */
        $user = auth('api')->user();
        $result = $this->checkInService->checkInToday($user);

        if ($result['already_checked_in']) {
            return response()->json([
                'message' => 'Anda sudah melakukan check-in hari ini. Check-in hanya dapat dilakukan satu kali per hari.',
                'data' => $result['status'],
            ], 422);
        }

        return response()->json([
            'message' => 'Check-in hari ini berhasil dicatat!',
            'data' => [
                ...$result['status'],
                'check_in_id' => $result['check_in']?->id,
            ],
        ], 201);
    }
}
