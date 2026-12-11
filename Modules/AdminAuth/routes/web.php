<?php

use Illuminate\Support\Facades\Route;
use Modules\AdminAuth\Http\Controllers\LoginController;

Route::prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::middleware('guest:admin')->group(function () {

            Route::get('/login', [LoginController::class, 'index'])
                ->name('login');

            Route::post('/login', [LoginController::class, 'login'])
                ->middleware('throttle:5,1')
                ->name('login.submit');

        });

        Route::middleware('auth:admin')->group(function () {

            Route::post('/logout', [LoginController::class, 'logout'])
                ->name('logout');

        });

    });
