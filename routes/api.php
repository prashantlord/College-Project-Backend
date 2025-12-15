<?php

use App\Http\Controllers\UserPost\DeletePostController;
use App\Http\Controllers\UserPost\EditPostController;
use App\Http\Controllers\UserPost\GetPostController;
use App\Http\Controllers\UserPost\CreatePostController;
use Illuminate\Support\Facades\Route;

require __DIR__ . "/auth.php";

Route::middleware(["auth:sanctum"])->group(function(): void {
    Route::apiResource("/posts", GetPostController::class)->only(['index', 'show']);
    Route::apiResource("/posts", CreatePostController::class)->only("store");
    Route::apiResource("/posts", EditPostController::class)->only("update");
    Route::apiResource("/posts", DeletePostController::class)->only("destroy");
});
