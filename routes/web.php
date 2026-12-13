<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BidController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/projects')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Daftar dan detail proyek bisa dilihat siapa saja.
Route::resource('projects', ProjectController::class)
    ->only(['index', 'show'])
    ->whereNumber('project');

Route::middleware('auth')->group(function () {
    Route::resource('projects', ProjectController::class)
        ->except(['index', 'show'])
        ->whereNumber('project');

    // Lelang
    Route::post('/projects/{project}/bids', [BidController::class, 'store'])
        ->whereNumber('project')->name('bids.store');
    Route::post('/projects/{project}/bids/{bid}/pick', [BidController::class, 'pick'])
        ->whereNumber(['project', 'bid'])->name('bids.pick');

    // Dasbor per peran
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Panel admin (otorisasi lewat UserPolicy di controller)
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    Route::patch('/admin/users/{user}/role', [AdminController::class, 'updateRole'])
        ->whereNumber('user')->name('admin.users.role');
    Route::delete('/admin/users/{user}', [AdminController::class, 'destroyUser'])
        ->whereNumber('user')->name('admin.users.destroy');
});
