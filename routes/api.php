<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Endpoint untuk login
Route::post('/login', [AuthController::class, 'login']);

// Endpoint untuk logout (pakai middleware auth:sanctum)
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

// Endpoint untuk mendapatkan user yang sedang login
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
