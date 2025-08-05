<?php

use App\Http\Controllers\BarangayProfileController;



Route::prefix('barangay-profiles')->middleware(['hasPermission:manage barangay profile'])->group(function () {
    Route::get('/', [BarangayProfileController::class, 'index']);
    Route::post('/', [BarangayProfileController::class, 'update']);
    // removable to must be moved to pulitikaph
    Route::post('update-path', [BarangayProfileController::class, 'updatePath']);
});
