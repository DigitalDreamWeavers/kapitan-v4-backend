<?php

use App\Http\Controllers\BarangayStreetController;

Route::group(['prefix' => 'streets', 'middleware' => 'hasPermission:manage barangay streets'], function () {
    Route::get('/', [BarangayStreetController::class, 'index']);
    Route::post('/', [BarangayStreetController::class, 'store']);
    Route::get('/{id}', [BarangayStreetController::class, 'show']);
    Route::put('/{id}', [BarangayStreetController::class, 'update']);
    Route::delete('/{id}', [BarangayStreetController::class, 'destroy']);
});