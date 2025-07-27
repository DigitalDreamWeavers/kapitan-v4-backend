<?php

use App\Http\Controllers\BarangayContentController;
Route::prefix('barangay-contents')->middleware(['hasPermission:manage barangay profile'])->group(function () {
    Route::get('/', [BarangayContentController::class, 'index']);
    Route::post('/', [BarangayContentController::class, 'update']);
});