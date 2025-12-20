<?php

use App\Http\Controllers\Auth\GetUserController;
use App\Http\Controllers\Auth\LoginUserController;
use App\Http\Controllers\Auth\RegisterUserController;
use Illuminate\Support\Facades\Route;

Route::prefix("auth")->group(function () {
    Route::post('/register', [RegisterUserController::class, 'store']);
    Route::post('/login', [LoginUserController::class, 'store']);

    Route::middleware(["auth:sanctum"])->group(function () {
        Route::get('/users', [GetUserController::class, 'index']);
        Route::delete('/logout', [LoginUserController::class, 'destroy']);
        Route::delete('/logout-all', [LoginUserController::class, 'destroyAll']);
    });
});

