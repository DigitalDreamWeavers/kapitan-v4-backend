<?php

use App\Http\Controllers\BarangayEventController;
Route::prefix('barangay-events')->middleware('hasPermission:manage barangay events')->group(function () {
    Route::get('/', [BarangayEventController::class, 'index']);
    Route::get('/upcoming-events', [BarangayEventController::class, 'upcomingEvents']);
    Route::post('/', [BarangayEventController::class, 'store']);
    Route::get('/{id}', [BarangayEventController::class, 'show']);
    Route::post('/{id}', [BarangayEventController::class, 'update']);
    Route::delete('/{id}', [BarangayEventController::class, 'destroy']);
});