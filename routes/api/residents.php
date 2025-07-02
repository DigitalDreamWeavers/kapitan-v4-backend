<?php

use App\Http\Controllers\ResidentController;


Route::prefix('residents')->middleware(['hasPermission:manage barangay residents'])->group(function () {
    Route::get('/', [ResidentController::class, 'index']);
    Route::get('/{id}', [ResidentController::class, 'show']);
    Route::post('/', [ResidentController::class, 'store']);
    Route::post('/check', [ResidentController::class, 'checkExistingResident']);
    Route::post('/{id}', [ResidentController::class, 'update']);
    Route::delete('/{id}', [ResidentController::class, 'destroy']);
    Route::get('/activities/{id}', [ResidentController::class, 'activities']);

    // Add more tenant-specific routes here
});