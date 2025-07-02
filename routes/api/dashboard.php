<?php

use App\Http\Controllers\DashboardController;

Route::group(
    [
        
    ],
    function () {
        Route::get('/my-barangay', [DashboardController::class, 'myBarangay']);
        Route::get('/statistics', [DashboardController::class, 'statistics']);
        Route::get('/server', [DashboardController::class, 'server']);
        Route::get('/recent-residents', [DashboardController::class, 'recentResidents']);
    }
);