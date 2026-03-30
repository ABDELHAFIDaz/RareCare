<?php

use App\Http\Controllers\PatientController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;

// ── Public (no token needed) ──────────────────────────────
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);
Route::post('/refresh',  [AuthController::class, 'refresh']);

// ── Protected (valid JWT required) ────────────────────────
Route::middleware('auth:api')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [AuthController::class, 'profile']);

    // ── Patients — protected by role ──────────────────────

    // Everyone (admin, doctor, researcher) can view
    Route::get('/patients',      [PatientController::class, 'index']);
    Route::get('/patients/{id}', [PatientController::class, 'show']);

    // Doctor + Admin can create & update
    Route::middleware('role:admin,doctor')->group(function () {
        Route::post('/patients',          [PatientController::class, 'store']);
        Route::put('/patients/{id}',      [PatientController::class, 'update']);
        Route::patch('/patients/{id}',    [PatientController::class, 'update']);
    });

    // Admin only can delete
    Route::middleware('role:admin')->group(function () {
        Route::delete('/patients/{id}', [PatientController::class, 'destroy']);
    });

    // ── Chatbot — all authenticated users ─────────────────
    Route::prefix('chat')->group(function () {
        Route::post('/session',                [ChatbotController::class, 'startSession']);
        Route::post('/{sessionId}/message',    [ChatbotController::class, 'sendMessage']);
        Route::get('/{sessionId}/history',     [ChatbotController::class, 'getHistory']);
        Route::delete('/{sessionId}',          [ChatbotController::class, 'deleteSession']);
    });

});
