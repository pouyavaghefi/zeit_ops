<?php

use Illuminate\Support\Facades\Route;
use Modules\AdminCMS\Http\Controllers\NavbarController;

Route::middleware(['web', 'auth:admin'])
    ->prefix('admin/cms')
    ->name('admin.cms.')
    ->group(function () {

        Route::resource('navbar', NavbarController::class)
            ->except(['show']);

    });
