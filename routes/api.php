<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// auth api
Route::controller(AuthController::class)->group(function () {
    Route::post('/register', 'register');
    Route::post('/login', 'login');
});

Route::controller(AuthController::class)->middleware('auth:sanctum')->group(function () {
    Route::get('/me', 'getAuthUser');

    Route::post('/logout', 'logout');

    Route::apiResource("customers", CustomerController::class);
});