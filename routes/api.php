<?php

use App\Http\Controllers\Feed\EditFeedController;
use App\Http\Controllers\Feed\GetFeedController;
use App\Http\Controllers\UserPost\CreatePostController;
use App\Http\Controllers\UserPost\DeletePostController;
use App\Http\Controllers\UserPost\EditPostController;
use App\Http\Controllers\UserPost\GetPostController;
use Illuminate\Support\Facades\Route;

require __DIR__ . "/auth.php";

Route::middleware(["auth:sanctum"])->group(function (): void {

    // Getting Data for a Specific User
    Route::apiResource("/posts", GetPostController::class)->only(['index', 'show']);
    Route::apiResource("/posts", CreatePostController::class)->only("store");
    Route::apiResource("/posts", EditPostController::class)->only("update");
    Route::apiResource("/posts", DeletePostController::class)->only("destroy");

    // Actual Public feed
    Route::prefix("public")->group(function () {
        Route::apiResource("/feeds", GetFeedController::class)->only("index");
        Route::apiResource("/feeds", EditFeedController::class)->only("update");
    });
});
