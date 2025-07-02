<?php

use App\Http\Controllers\ProvinceController;

Route::group(
    [
        'prefix' => 'provinces'
    ],
    function () {
        Route::get('/', [ProvinceController::class, 'index']);
    }
);