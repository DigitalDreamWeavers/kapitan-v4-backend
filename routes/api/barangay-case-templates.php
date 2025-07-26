<?php

use App\Http\Controllers\BarangayCaseTemplateController;
Route::prefix('barangay-case-templates')
    ->middleware('hasPermission:manage barangay case templates')
    ->group(function () {
        Route::get('/', [BarangayCaseTemplateController::class, 'index']);
        Route::post('/', [BarangayCaseTemplateController::class, 'store']);
        Route::get('/templates', [BarangayCaseTemplateController::class, 'getTemplates']);
        Route::post('/{id}', [BarangayCaseTemplateController::class, 'update']);
        Route::delete('/{id}', [BarangayCaseTemplateController::class, 'destroy']);
        Route::get('/{id}', [BarangayCaseTemplateController::class, 'show']);
    });