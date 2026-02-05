<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;

Route::prefix('auth')
    ->group(function () {
        Route::post('register', [AuthController::class, 'register']);
        Route::post('login', [AuthController::class, 'login']);

        Route::middleware('auth:api')
            ->group(function () {
                Route::post('me', [AuthController::class, 'me']);
                Route::post('refresh', [AuthController::class, 'refresh']);
                Route::post('logout', [AuthController::class, 'logout']);
            });
    });

Route::middleware('auth:api')->apiResource('orders', OrderController::class);
