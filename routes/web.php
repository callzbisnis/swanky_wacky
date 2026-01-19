<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view(view: 'blog.index');
});

// Validasi
Route::middleware(['guest'])->group(function () {
    Route::get('/', [LoginController::class, 'index'])->name('login');
    Route::post('/', [LoginController::class, 'login']);
});

Route::middleware(['auth'])->group(function () {
    // logout
    Route::get('/logout', [LoginController::class, 'logout']);
    // Index
    Route::get('/super-admin', [BlogController::class, 'index'])->middleware('super-admin');
    Route::get('/admin', [BlogController::class, 'index']);

    // ------------------ CRUD ------------------ //
    // Create
    Route::get('/post/create', [BlogController::class, 'create'])->name('blog.create');
    Route::post('/post', [BlogController::class, 'store'])->name('blog.store');

    // Create Account
    Route::get('/user/create', [BlogController::class, 'createUser'])->name('User.create');
    Route::post('/user', [BlogController::class, 'storeUser'])->name('User.store');

    // Update
    Route::get('/post/{id}', [BlogController::class, 'edit'])->name('blog.edit');
    Route::put('/post/{id}', [BlogController::class, 'update'])->name('blog.update');

    // Delete
    Route::delete('/post/{id}', [BlogController::class, 'destroy'])->name('blog.destroy');
});

//Untuk Guest
Route::get('/swanky-wacky', [BlogController::class, 'guest']);

// Read
Route::get('/article/{id}/{title}', [BlogController::class, 'show'])->name('blog.article');