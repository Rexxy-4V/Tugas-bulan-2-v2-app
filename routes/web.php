<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\DashboardController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/tasks', [TaskController::class, 'showPage'])->name('dashboard.tasks'); // Halaman To-Do List
    Route::get('/dashboard/images', [ImageController::class, 'showPage'])->name('dashboard.images'); // Halaman Upload Gambar

    Route::post('/images', [ImageController::class, 'store'])->name('images.store');
    Route::delete('/images/{id}', [ImageController::class, 'destroy'])->name('images.destroy');

    Route::resource('comments', CommentController::class)->except(['show']); // Index, store, edit, update, destroy

    Route::get('/api/tasks', [TaskController::class, 'index']);
    Route::post('/api/tasks', [TaskController::class, 'store']);
    Route::patch('/api/tasks/{id}', [TaskController::class, 'update']);
    Route::delete('/api/tasks/{id}', [TaskController::class, 'destroy']);
});

// Contoh route protected
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/settings', function () {
        return 'Admin Settings';
    });
});
