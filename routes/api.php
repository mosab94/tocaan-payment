<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::middleware('api')
    ->prefix('auth')
    ->group(function () {

        Route::post('login', [AuthController::class, 'login']);

        Route::middleware('auth:api')
            ->group(function () {
                Route::post('me', [AuthController::class, 'me']);
                Route::post('refresh', [AuthController::class, 'refresh']);
                Route::post('logout', [AuthController::class, 'logout']);
            });
    });
