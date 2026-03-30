<?php
// app/Http/Controllers/Api/AuthController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

    public function register(Request $request): JsonResponse
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|unique:users',
            'password' => 'required|string|min:6|confirmed', // needs password_confirmation field
            'role'     => 'sometimes|in:admin,doctor,researcher',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role ?? 'researcher',
        ]);

        $accessToken  = auth()->login($user);
        $refreshToken = $this->generateRefreshToken($user);

        return $this->respondWithTokens($accessToken, $refreshToken, $user, 201);
    }


    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('email', 'password');

        if (!$accessToken = auth()->attempt($credentials)) {
            return response()->json([
                'error' => 'Invalid email or password',
            ], 401);
        }

        $user         = auth()->user();
        $refreshToken = $this->generateRefreshToken($user);

        return $this->respondWithTokens($accessToken, $refreshToken, $user);
    }


    public function refresh(Request $request): JsonResponse
    {
        $request->validate([
            'refresh_token' => 'required|string',
        ]);

        try {
            $user = auth()->setToken($request->refresh_token)->authenticate();

            if (!$user) {
                return response()->json(['error' => 'Invalid refresh token'], 401);
            }

            auth()->invalidate(false);

            $newAccessToken  = auth()->login($user);
            $newRefreshToken = $this->generateRefreshToken($user);

            return $this->respondWithTokens($newAccessToken, $newRefreshToken, $user);

        } catch (\Tymon\JWTAuth\Exceptions\TokenExpiredException $e) {
            return response()->json(['error' => 'Refresh token expired, please login again'], 401);
        } catch (\Tymon\JWTAuth\Exceptions\JWTException $e) {
            return response()->json(['error' => 'Invalid refresh token'], 401);
        }
    }


    public function logout(): JsonResponse
    {
        auth()->logout();

        return response()->json(['message' => 'Successfully logged out']);
    }


    public function profile(): JsonResponse
    {
        return response()->json($this->formatUser(auth()->user()));
    }


    private function generateRefreshToken(User $user): string
    {
        return auth()->claims([
            'type' => 'refresh',
        ])->setTTL(config('jwt.refresh_ttl'))->login($user);
    }

    private function respondWithTokens(
        string $accessToken,
        string $refreshToken,
        User   $user,
        int    $status = 200
    ): JsonResponse {
        return response()->json([
            'access_token'  => $accessToken,
            'refresh_token' => $refreshToken,
            'token_type'    => 'Bearer',
            'expires_in'    => config('jwt.ttl') * 60,
            'user'          => $this->formatUser($user),
        ], $status);
    }

    private function formatUser(User $user): array
    {
        return [
            'id'    => $user->id,
            'name'  => $user->name,
            'email' => $user->email,
            'role'  => $user->role,
        ];
    }
}