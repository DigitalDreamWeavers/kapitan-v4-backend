<?php

use App\Http\Controllers\BarangayDocumentController;
Route::prefix('barangay-documents')->middleware('hasPermission:manage barangay documents')->group(function () {
    Route::get('/', [BarangayDocumentController::class, 'index']);
    Route::post('/', [BarangayDocumentController::class, 'store']);
    Route::post('/{id}', [BarangayDocumentController::class, 'download']);
});