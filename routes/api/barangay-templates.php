<?php

use App\Http\Controllers\BarangayDocumentTemplateController;

Route::prefix('barangay-document-templates')->middleware('hasPermission:manage barangay document templates')->group(function () {
    Route::get('/templates', [BarangayDocumentTemplateController::class, 'getTemplatesByConstituentType']);
    Route::get('/{id}', [BarangayDocumentTemplateController::class, 'show']);
    Route::get('/', [BarangayDocumentTemplateController::class, 'index']);
    Route::post('/', [BarangayDocumentTemplateController::class, 'store']);
    Route::post('/{id}', [BarangayDocumentTemplateController::class, 'update']);
    Route::delete('/{id}', [BarangayDocumentTemplateController::class, 'destroy']);
});