<?php

use App\Http\Controllers\DashboardController;

Route::group(
    [
        'prefix' => 'dashboard',
    ],
    function () {
        Route::get('/statistics', [DashboardController::class, 'statistics']);
        Route::get('/server', [DashboardController::class, 'server']);
        Route::get('/recent-residents', [DashboardController::class, 'recentResidents']);
        Route::get('/documents', [DashboardController::class, 'generatedDocuments']);
        Route::get('/residents', [DashboardController::class, 'residents']);
        Route::get('/residents-bar-graph', [DashboardController::class, 'residentsBarGraph']);
    }
);