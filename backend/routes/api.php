<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatbotController;


// Chatbot routes
Route::prefix('chat')->group(function () {
    Route::post('/', [ChatbotController::class, 'chat']);
    Route::post('/reset', [ChatbotController::class, 'reset']);
});

// Health check
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'service' => 'e-Chem Chatbot API',
        'timestamp' => now()->toIso8601String()
    ]);
});