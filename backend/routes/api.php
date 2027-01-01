<?php
use App\Http\Controllers\{AuthController, CollectionController, MediaController};
use App\Http\Middleware\CreatorOnly;
use Illuminate\Support\Facades\Route;

// public
Route::post('auth/register', [AuthController::class, 'register']);
Route::post('auth/login', [AuthController::class, 'login']);
Route::get('media', [MediaController::class, 'index']);
Route::get('media/{media}', [MediaController::class, 'show']);

// wajib login
Route::middleware('auth:api')->group(function () {
    Route::get('me', [AuthController::class, 'me']);
    Route::post('auth/logout', [AuthController::class, 'logout']);
    Route::get('collection', [CollectionController::class, 'index']);
    Route::post('collection/{media}', [CollectionController::class, 'store']);
    Route::delete('collection/{media}', [CollectionController::class, 'destroy']);

    // Creator Studio
    Route::middleware(CreatorOnly::class)->group(function () {
        Route::post('media', [MediaController::class, 'store']);
        Route::patch('media/{media}', [MediaController::class, 'update']);
        Route::delete('media/{media}', [MediaController::class, 'destroy']);
    });
});
