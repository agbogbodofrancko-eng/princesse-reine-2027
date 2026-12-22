<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/admin/login', [AdminController::class, 'loginForm'])->name('login');
Route::post('/admin/login', [AdminController::class, 'login'])->middleware('throttle:5,1');

Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index']);
    Route::post('/princesses', [AdminController::class, 'store']);
    Route::get('/princesses/{princesse}/edit', [AdminController::class, 'editPrincesse']);
    Route::put('/princesses/{princesse}', [AdminController::class, 'updatePrincesse']);
    Route::delete('/princesses/{princesse}', [AdminController::class, 'destroy']);
    Route::post('/posts', [AdminController::class, 'storePost']);
    Route::get('/posts/{post}/edit', [AdminController::class, 'editPost']);
    Route::put('/posts/{post}', [AdminController::class, 'updatePost']);
    Route::delete('/posts/{post}', [AdminController::class, 'destroyPost']);
    Route::post('/logout', [AdminController::class, 'logout']);
});