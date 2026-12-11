<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

/**
 * Controller Autentikasi berbasis JWT (JSON Web Token) untuk FlipPlay API.
 * Menyediakan endpoint publik (register, login) dan terproteksi (me, logout, refresh).
 */
class AuthController extends Controller
{
    /**
     * Registrasi akun baru FlipPlay (default role: 'user', dapat memilih 'creator').
     * Mengembalikan JWT access token dan data user (201 Created).
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'] ?? 'user',
        ]);

        /** @var string $token */
        $token = auth('api')->login($user);

        return response()->json([
            'message' => 'Registrasi berhasil.',
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 60,
            'user' => new UserResource($user),
        ], 201);
    }

    /**
     * Login pengguna menggunakan email dan password untuk mendapatkan JWT Token.
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $credentials = $request->validated();

        if (! $token = auth('api')->attempt($credentials)) {
            return response()->json([
                'message' => 'Email atau password salah.',
            ], 401);
        }

        return response()->json([
            'message' => 'Login berhasil.',
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 60,
            'user' => new UserResource(auth('api')->user()),
        ], 200);
    }

    /**
     * Menampilkan profil pengguna yang sedang terautentikasi via JWT (/api/me).
     */
    public function me(): JsonResponse
    {
        /** @var User $user */
        $user = auth('api')->user();
        $user->load(['media', 'createdMedia']);

        return response()->json([
            'user' => new UserResource($user),
        ], 200);
    }

    /**
     * Logout pengguna dengan menginvalidasi (blacklist) token JWT yang sedang digunakan.
     */
    public function logout(): JsonResponse
    {
        auth('api')->logout();

        return response()->json([
            'message' => 'Logout berhasil. Token JWT telah dinonaktifkan.',
        ], 200);
    }

    /**
     * Memperbarui token JWT yang masih berada dalam periode refresh.
     */
    public function refresh(): JsonResponse
    {
        /** @var string $token */
        $token = auth('api')->refresh();

        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 60,
            'user' => new UserResource(auth('api')->user()),
        ], 200);
    }
}
