<?php

use App\Http\Controllers\BarangayDocumentRequestController;

Route::prefix('barangay-document-requests')
    ->middleware('hasPermission:manage barangay documents')
    ->group(function () {
        Route::get('/', [BarangayDocumentRequestController::class, 'index']);
        Route::post('/validate', [BarangayDocumentRequestController::class, 'validateRequest']);
        Route::post('/approve', [BarangayDocumentRequestController::class, 'approveRequest']);
        Route::post('/reject', [BarangayDocumentRequestController::class, 'rejectRequest']);
        Route::post('/complete', [BarangayDocumentRequestController::class, 'completeRequest']);
        Route::get('/{id}', [BarangayDocumentRequestController::class, 'show']);
    });