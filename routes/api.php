<?php

use App\Http\Controllers\Api\CreatorStudioContentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MediaController;
use Illuminate\Support\Facades\Route;

Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::post('/media/{media}/add-to-collection', [MediaController::class, 'addToCollection']);
    Route::delete('/media/{media}/remove-from-collection', [MediaController::class, 'removeFromCollection']);
    Route::get('/users/{user}/collection', [MediaController::class, 'userCollection']);

    Route::post('/media', [MediaController::class, 'store']);
    Route::match(['put', 'patch', 'post'], '/media/{media}', [MediaController::class, 'update']);
    Route::delete('/media/{media}', [MediaController::class, 'destroy']);
});

Route::middleware(['auth:api', 'role:creator'])->prefix('creator-studio')->group(function () {
    Route::get('/contents', [CreatorStudioContentController::class, 'index']);
    Route::post('/contents', [CreatorStudioContentController::class, 'store']);
    Route::get('/contents/{media}', [CreatorStudioContentController::class, 'show']);
    Route::match(['put', 'patch', 'post'], '/contents/{media}', [CreatorStudioContentController::class, 'update']);
    Route::delete('/contents/{media}', [CreatorStudioContentController::class, 'destroy']);
});

Route::get('/media', [MediaController::class, 'index']);
Route::get('/media/{media}', [MediaController::class, 'show']);
