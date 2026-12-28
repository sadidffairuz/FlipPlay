<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AnimeController;
use App\Http\Controllers\Api\WatchlistController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ContentController;
use App\Http\Controllers\Api\ContentWatchlistController;
use App\Http\Controllers\Api\AnimeWatchlistController;

// Public API: katalog lama Modul 4 dan katalog lintas media FlipPlay.
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);
Route::get('/animes', [AnimeController::class, 'index']);
Route::get('/animes/{anime}', [AnimeController::class, 'show']);
Route::get('/contents', [ContentController::class, 'index']);
Route::get('/contents/{content}', [ContentController::class, 'show']);

// Endpoint JWT wajib dan seluruh fitur personal/protected.
Route::middleware('auth:api')->group(function () {
 Route::get('/auth/me', [AuthController::class, 'me']);
 Route::post('/auth/logout', [AuthController::class, 'logout']);
 Route::post('/auth/refresh', [AuthController::class, 'refresh']);
 Route::get('/anime-watchlist', [AnimeWatchlistController::class, 'index']);
 Route::post('/anime-watchlist/{anime}', [AnimeWatchlistController::class, 'store']);
 Route::delete('/anime-watchlist/{anime}', [AnimeWatchlistController::class, 'destroy']);
 Route::get('/watchlist', [ContentWatchlistController::class, 'index']);
 Route::post('/watchlist/{content}', [ContentWatchlistController::class, 'store']);
 Route::delete('/watchlist/{content}', [ContentWatchlistController::class, 'destroy']);
 Route::get('/creator/contents', [ContentController::class, 'myContents'])->middleware('role:creator,admin');
 Route::post('/contents', [ContentController::class, 'store'])->middleware('role:creator,admin');
 Route::match(['put','patch'], '/contents/{content}', [ContentController::class, 'update'])->middleware('role:creator,admin');
 Route::delete('/contents/{content}', [ContentController::class, 'destroy'])->middleware('role:creator,admin');
 // CRUD anime Modul 4 diproteksi untuk operasi tulis.
 Route::post('/animes', [AnimeController::class, 'store'])->middleware('role:creator,admin');
 Route::match(['put','patch'], '/animes/{anime}', [AnimeController::class, 'update'])->middleware('role:creator,admin');
 Route::delete('/animes/{anime}', [AnimeController::class, 'destroy'])->middleware('role:creator,admin');
});
