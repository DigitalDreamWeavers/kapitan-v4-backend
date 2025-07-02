<?php

use App\Http\Controllers\BarangayController;


Route::group(
    [
        'prefix' => 'barangays'
    ],
    function () {
        Route::get('/', [BarangayController::class, 'index']);
    }
);