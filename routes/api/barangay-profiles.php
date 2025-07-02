<?php

use App\Http\Controllers\BarangayProfileController;



Route::prefix('barangay-profiles')->middleware(['hasPermission:manage barangay profile'])->group(function () {
    Route::get('/', [BarangayProfileController::class, 'index']);
    Route::post('/', [BarangayProfileController::class, 'update']);
    // Add more tenant-specific routes here
});
