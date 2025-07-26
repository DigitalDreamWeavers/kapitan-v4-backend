<?php

use App\Http\Controllers\BarangayCaseDocumentController;

Route::prefix('barangay-case-documents')->middleware('hasPermission:manage barangay cases')->group(function () {
    Route::get('/', [BarangayCaseDocumentController::class, 'index']);
    Route::post('/', [BarangayCaseDocumentController::class, 'store']);
    Route::post('/{id}', [BarangayCaseDocumentController::class, 'download']);
});