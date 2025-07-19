<?php

use App\Http\Controllers\BarangayCaseTemplateController;
Route::prefix('barangay-case-templates')
    ->middleware('hasPermission:manage barangay case templates')
    ->group(function () {
        Route::get('/', [BarangayCaseTemplateController::class, 'index']);
        Route::post('/', [BarangayCaseTemplateController::class, 'store']);
        Route::post('/', [BarangayCaseTemplateController::class, 'update']);
        Route::delete('/{id}', [BarangayCaseTemplateController::class, 'destroy']);
        Route::get('/{id}/edit', [BarangayCaseTemplateController::class, 'edit']);
    });