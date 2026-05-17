<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Auth\SetupController; // Tambahkan ini
use App\Http\Controllers\Admin\MasterController; 
use App\Http\Controllers\User\UserController; 
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\TicketController as AdminTicketController;
use App\Http\Controllers\Admin\CommentController as AdminCommentController;
use App\Http\Controllers\User\TicketController as UserTicketController;
use App\Http\Controllers\User\CommentController as UserCommentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// --- AUTH GOOGLE ---
Route::get('auth/google', [GoogleController::class, 'redirect'])->name('google.redirect');
Route::get('auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');

// --- MIDDLEWARE AUTH (WAJIB LOGIN) ---
Route::middleware('auth')->group(function () {

    // 1. SETUP PROFILE (Halaman ini JANGAN kena middleware check.profile biar ga looping)
    Route::get('/setup', [SetupController::class, 'index'])->name('setup.index');
    Route::post('/setup', [SetupController::class, 'update'])->name('setup.update');

    // --- SEMUA RUTE DI BAWAH INI WAJIB SUDAH ISI DEPARTEMEN ---
    Route::middleware(['setup'])->group(function () {

        // Dashboard Redirector
        Route::get('/dashboard', function () {
            return auth()->user()->role === 'admin' 
                ? redirect()->route('admin.dashboard') 
                : redirect()->route('user.dashboard');
        })->name('dashboard');

        // Group KHUSUS ADMIN
        Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
            Route::get('/dashboard', [MasterController::class, 'index'])->name('dashboard');
            Route::resource('/category', CategoryController::class);
            Route::resource('/tickets', AdminTicketController::class);
            Route::resource('/comments', AdminCommentController::class);
        });

        // Group KHUSUS USER
        Route::middleware(['role:user'])->prefix('user')->name('user.')->group(function () {
            Route::get('/dashboard', [UserController::class, 'index'])->name('dashboard');
            Route::resource('/tickets', UserTicketController::class);
            Route::resource('/comments', UserCommentController::class);
        });

        // Profile
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });
});

require __DIR__.'/auth.php';