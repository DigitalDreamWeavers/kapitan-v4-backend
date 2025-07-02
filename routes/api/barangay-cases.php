<?php

use App\Http\Controllers\BarangayCaseController;


Route::group([
    'prefix' => 'barangay-cases',
    'middleware' => ['hasPermission:manage barangay cases', 'barangay.settings.init']
], function () {
    Route::get('/', [BarangayCaseController::class, 'index']);
    Route::get('/{id}', [BarangayCaseController::class, 'show']);
    Route::post('/', [BarangayCaseController::class, 'store']);
    Route::post('/{id}', [BarangayCaseController::class, 'update']);
    Route::delete('/{id}', [BarangayCaseController::class, 'destroy']);
});