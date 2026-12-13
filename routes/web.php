<?php

use App\Http\Controllers\AuthController;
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

// Membuat, mengubah, dan menghapus proyek wajib login.
Route::middleware('auth')->group(function () {
    Route::resource('projects', ProjectController::class)
        ->except(['index', 'show'])
        ->whereNumber('project');
});
