<?php

use App\Http\Controllers\BarangayPersonnelController;

Route::prefix('barangay-personnels')->middleware('hasPermission:manage barangay profile')->group(function () {
    Route::get('/', [BarangayPersonnelController::class, 'index']);
    Route::post('/', [BarangayPersonnelController::class, 'store']);
    Route::get('/{id}', [BarangayPersonnelController::class, 'show']);
    Route::post('/{id}', [BarangayPersonnelController::class, 'update']);
    Route::delete('/{id}', [BarangayPersonnelController::class, 'destroy']);
});