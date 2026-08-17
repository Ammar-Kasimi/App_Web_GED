<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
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
    Route::get('/documents/{document}/preview', [DocumentController::class, 'preview'])->name('documents.preview');
    Route::get('/documents-export/excel', [DocumentController::class, 'exportExcel'])->name('documents.export.excel');
    Route::get('/documents-export/pdf', [DocumentController::class, 'exportPdf'])->name('documents.export.pdf');

    // Favorites
    Route::post('/documents/{document}/favorite', [DocumentController::class, 'toggleFavorite'])->name('documents.favorite.toggle');

    // Version history
    Route::get('/documents/{document}/versions', [DocumentController::class, 'versions'])->name('documents.versions');
    Route::get('/document-versions/{version}/download', [DocumentController::class, 'downloadVersion'])->name('document-versions.download');

    // Notifications - available to any logged in user
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');

    // Profile - every logged in user can view/edit their own, no admin needed
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// Admin-only routes - protected by the 'admin' middleware (see bootstrap/app.php)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('users', UserController::class)->only(['index', 'edit', 'update', 'destroy']);
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
});

// Redirect root to dashboard or login
Route::get('/', function () {
    return redirect()->route(auth()->check() ? 'dashboard' : 'login');
});
