<?php

use App\Http\Controllers\Api\Auth\LoginUserController;
use App\Http\Controllers\Api\Auth\RegisterUserController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\PublicPostController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [RegisterUserController::class, 'store']);
Route::post('/login', action: [LoginUserController::class, 'store']);

Route::middleware('auth:sanctum')->group(function (): void {
    Route::apiResource('/users', UserController::class)->except('store');
    Route::delete('/logout', [LoginUserController::class, 'destroy']);

    Route::apiResource('/posts', PostController::class);
    Route::put('/posts/interactions/{post}', [PostController::class, 'interaction']);

    Route::prefix('public')->group(function (): void {
        Route::apiResource('/posts/comments', CommentController::class)->except(['index', 'show']);
    });
});
Route::prefix('public')->group(function () {
    Route::apiResource('/posts', PublicPostController::class)->only(['index', 'show']);
});
