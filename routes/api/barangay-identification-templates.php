<?php

use App\Http\Controllers\BarangayIdentificationTemplateController;

Route::prefix('barangay-identification-templates')->middleware('hasPermission:manage barangay identification templates')->group(function () {
    Route::get('/available-templates', [BarangayIdentificationTemplateController::class, 'getAvailableTemplates']);
    Route::get('/', [BarangayIdentificationTemplateController::class, 'index']);
    Route::post('/', [BarangayIdentificationTemplateController::class, 'store']);
    Route::post('/{id}', [BarangayIdentificationTemplateController::class, 'update']);
    Route::get('/{id}/edit', [BarangayIdentificationTemplateController::class, 'edit']);
    Route::get('/{id}/preview', [BarangayIdentificationTemplateController::class, 'preview']);
    Route::post('/{id}/download', [BarangayIdentificationTemplateController::class, 'download']);
    Route::delete('/{id}', [BarangayIdentificationTemplateController::class, 'destroy']);
});