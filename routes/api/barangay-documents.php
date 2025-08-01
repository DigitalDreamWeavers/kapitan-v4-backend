<?php

use App\Http\Controllers\BarangayDocument\GenerateReports;
use App\Http\Controllers\BarangayDocumentController;

Route::prefix('barangay-documents')->middleware('hasPermission:manage barangay documents')->group(function () {
    Route::get('/', [BarangayDocumentController::class, 'index']);
    Route::post('/', [BarangayDocumentController::class, 'store']);
    Route::post('/generate-reports', GenerateReports::class);
    Route::get('/report', [BarangayDocumentController::class, 'report']);
    Route::post('/{id}', [BarangayDocumentController::class, 'download']);
});