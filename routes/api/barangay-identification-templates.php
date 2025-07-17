<?php

use App\Http\Controllers\BarangayIdentificationTemplateController;

Route::prefix('barangay-identification-templates')->middleware('hasPermission:manage barangay residents')->group(function () {
    Route::get('/', [BarangayIdentificationTemplateController::class, 'index']);
    Route::post('/store', [BarangayIdentificationTemplateController::class, 'store']);
    Route::post('/{id}/update', [BarangayIdentificationTemplateController::class, 'update']);
});