<?php

use App\Http\Controllers\Api\ApiReportController;
use App\Http\Controllers\Api\HermesWebhookController;
use App\Http\Controllers\Api\TelegramWebhookController;
use Illuminate\Support\Facades\Route;

Route::prefix('reports')->group(function () {
    Route::get('/', [ApiReportController::class, 'index']);
    Route::post('/', [ApiReportController::class, 'store']);
    Route::get('/{ticket}', [ApiReportController::class, 'show']);
    Route::patch('/{ticket}/status', [ApiReportController::class, 'updateStatus']);
});

Route::post('/ai/analyze', [ApiReportController::class, 'analyze']);

// Webhook endpoints
Route::post('/telegram/webhook', [TelegramWebhookController::class, 'handleWebhook']);
Route::post('/hermes/webhook', [HermesWebhookController::class, 'handleWebhook']);
