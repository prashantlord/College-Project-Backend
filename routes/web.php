<?php

use App\Http\Controllers\Cms\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (! Auth::user()) {
        return redirect(route('login'));
    } else {
        return redirect(route('dashboard'));
    }
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('/dashboard', DashboardController::class)->name('index', 'dashboard');
    Route::delete('/dashboard/users/{user}', [DashboardController::class, 'destroyUser'])->name('dashboard.users.destroy');
    Route::delete('/dashboard/posts/{post}', [DashboardController::class, 'destroyPost'])->name('dashboard.posts.destroy');
});

require __DIR__.'/auth.php';
