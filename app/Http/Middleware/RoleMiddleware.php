<?php
//OTORISASI

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware Authorization berbasis Role (Role-Based Access Control).
 * Memastikan pengguna yang terautentikasi memiliki salah satu role yang diizinkan
 * sebelum mengakses resource tertentu (misalnya Creator Studio hanya untuk role 'creator').
 */
class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'message' => 'Unauthenticated. Silakan login terlebih dahulu menggunakan JWT.',
            ], 401);
        }

        if (!in_array($user->role, $roles, true)) {
            return response()->json([
                'message' => 'Forbidden. Akses ditolak karena role Anda (' . $user->role . ') tidak memiliki izin. Role yang dibutuhkan: ' . implode(', ', $roles) . '.',
            ], 403);
        }

        return $next($request);
    }
}
