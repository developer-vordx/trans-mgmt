<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TranslationController;
use App\Http\Controllers\Api\TagController;
use App\Http\Controllers\Api\ExportController;

Route::post('/auth/token', [AuthController::class, 'token']);

Route::middleware('token.auth')->group(function () {
    Route::get('/tags', [TagController::class, 'index']);

    Route::get('/translations', [TranslationController::class, 'index']);
    Route::post('/translations', [TranslationController::class, 'store']);
    Route::get('/translations/{translation}', [TranslationController::class, 'show']);
    Route::put('/translations/{translation}', [TranslationController::class, 'update']);
    Route::delete('/translations/{translation}', [TranslationController::class, 'destroy']);

    Route::get('/export', [ExportController::class, 'export']);
});
