<?php 

use App\Http\Controllers\BarangayIdentificationController;

Route::prefix('barangay-identifications')->middleware('hasPermission:manage barangay residents')->group(function () {
    Route::get('/', [BarangayIdentificationController::class, 'index']);
    Route::post('/store', [BarangayIdentificationController::class, 'store']);
    Route::post('/download', [BarangayIdentificationController::class, 'download']);
});