<?php

use Illuminate\Routing\Redirector;
use Illuminate\Http\RedirectResponse;
use App\Http\Controllers\Cms\AdminController;
use App\Http\Controllers\Cms\DashboardController;
use App\Http\Controllers\Cms\PostController;
use App\Http\Controllers\Cms\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function (): Redirector|RedirectResponse {
    if (! Auth::user()) {
        return redirect(route('login'));
    }

    return redirect(route('dashboard'));
});

Route::middleware(['auth', 'role:admin'])->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // User management routes
    Route::get('/dashboard/users', [UserController::class, 'index'])->name('dashboard.users.index');
    Route::post('/dashboard/users', [UserController::class, 'store'])->name('dashboard.users.store');
    Route::get('/dashboard/users/{id}', [UserController::class, 'show'])->name('dashboard.users.show');
    Route::delete('/dashboard/users/{id}', [UserController::class, 'destroy'])->name('dashboard.users.destroy');

    // Admin management routes
    Route::get('/dashboard/admins', [AdminController::class, 'index'])->name('dashboard.admins.index');
    Route::post('/dashboard/admins', [AdminController::class, 'store'])->name('dashboard.admins.store');
    Route::delete('/dashboard/admins/{id}', [AdminController::class, 'destroy'])->name('dashboard.admins.destroy');

    // Post management routes
    Route::get('/dashboard/posts/{id}', [PostController::class, 'show'])->name('dashboard.posts.show');
    Route::delete('/dashboard/posts/{id}', [PostController::class, 'destroy'])->name('dashboard.posts.destroy');
});

require __DIR__.'/auth.php';
