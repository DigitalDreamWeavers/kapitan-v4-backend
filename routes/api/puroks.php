<?php

use App\Http\Controllers\BarangayPurokController;

Route::group(['prefix' => 'puroks', 'middleware' => 'hasPermission:manage barangay puroks'], function () {
    Route::get('/', [BarangayPurokController::class, 'index']);
    Route::post('/', [BarangayPurokController::class, 'store']);
    Route::get('/{id}', [BarangayPurokController::class, 'show']);
    Route::put('/{id}', [BarangayPurokController::class, 'update']);
    Route::delete('/{id}', [BarangayPurokController::class, 'destroy']);
});