<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// laravel/ui already generated this line in your web.php — keep it.
// It creates /login, /register, /logout, /password/reset, etc.
Auth::routes();

// Authenticated routes (any logged in user)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Documents - available to any logged in user
    // Ownership checks for edit/update/destroy happen via DocumentPolicy
    Route::resource('documents', DocumentController::class);
    Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
});

// Admin-only routes - protected by the 'admin' middleware (see bootstrap/app.php)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('users', UserController::class)->only(['index', 'edit', 'update', 'destroy']);
});

// Redirect root to dashboard or login
Route::get('/', function () {
    return redirect()->route(auth()->check() ? 'dashboard' : 'login');
});
