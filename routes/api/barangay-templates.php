<?php

use App\Http\Controllers\BarangayDocumentTemplateController;

Route::prefix('barangay-document-templates')->middleware('hasPermission:manage barangay document templates')->group(function () {
    Route::get('/document-types', [BarangayDocumentTemplateController::class, 'docTypes']);
    Route::get('/officials', [BarangayDocumentTemplateController::class, 'officials']);
    Route::get('/accounts', [BarangayDocumentTemplateController::class, 'accounts']);
    Route::get('/{id}', [BarangayDocumentTemplateController::class, 'show']);
    Route::get('/', [BarangayDocumentTemplateController::class, 'index']);
    Route::post('/', [BarangayDocumentTemplateController::class, 'store']);
    Route::put('/{id}', [BarangayDocumentTemplateController::class, 'update']);
});