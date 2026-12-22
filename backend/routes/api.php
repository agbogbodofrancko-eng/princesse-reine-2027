<?php

use App\Http\Controllers\ApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/princesses', [ApiController::class, 'index']);
Route::get('/posts', [ApiController::class, 'posts']);
Route::post('/votes', [ApiController::class, 'vote'])->middleware('throttle:20,1');