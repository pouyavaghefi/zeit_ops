<?php

use Illuminate\Support\Facades\Route;
use Modules\AdminDashboard\Http\Controllers\DashboardController;


Route::prefix('admin')
    ->name('admin.')
    ->middleware('auth:admin')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

    });
