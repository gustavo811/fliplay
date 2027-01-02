<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\CheckInService;
use Illuminate\Http\JsonResponse;

/**
 * ============================================================================
 * [PENANDA D2 - CONTROLLER API CHECK-IN & PEMBATASAN AKSES PENGGUNA]
 * ============================================================================
 * Controller untuk mengelola endpoint Check-in Harian & Daily Streak.
 *
 * - [Ketentuan Teknis 3]: Identitas pengguna ($user) selalu diambil dari token JWT
 *   pengguna yang sedang terautentikasi (auth('api')->user()), bukan dari input.
 * - [Aturan Bisnis 5]: Pengguna hanya dapat melihat & mencatat check-in miliknya sendiri.
 */
class CheckInController extends Controller
{
    public function __construct(private readonly CheckInService $checkInService)
    {
    }

    /**
     * [KEBUTUHAN FITUR 2 & 3]: Melihat status check-in hari ini dan streak pengguna.
     * Endpoint: GET /api/check-in (Status: 200 OK)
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
     * [KEBUTUHAN FITUR 1 & ATURAN BISNIS 1]: Melakukan check-in untuk hari ini.
     * Tanggal ditentukan oleh backend (WIB). Jika hari ini sudah pernah check-in,
     * sistem menolak dengan HTTP Status 422.
     * Endpoint: POST /api/check-in (Status: 201 Created / 422 Rejected)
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
