<?php

use App\Http\Controllers\BarangayPositionController;
Route::prefix('barangay-positions')->middleware('hasPermission:manage barangay positions')
    ->group(function () {
        Route::get('/', [BarangayPositionController::class, 'index']);
        Route::get('/{id}', [BarangayPositionController::class, 'show']);
        Route::post('/', [BarangayPositionController::class, 'store']);
        Route::put('/{id}', [BarangayPositionController::class, 'update']);
        Route::delete('/{id}', [BarangayPositionController::class, 'destroy']);
    });