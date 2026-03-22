<?php

use App\Http\Controllers\PatientController;
use App\Http\Controllers\ChatbotController;
use Illuminate\Support\Facades\Route;

Route::apiResource('patients', PatientController::class);

Route::prefix('chat')->group(function () {
    Route::post('/session', [ChatbotController::class, 'startSession']);
    Route::post('/{sessionId}/message', [ChatbotController::class, 'sendMessage']);
    Route::get('/{sessionId}/history', [ChatbotController::class, 'getHistory']);
    Route::delete('/{sessionId}', [ChatbotController::class, 'deleteSession']);
});