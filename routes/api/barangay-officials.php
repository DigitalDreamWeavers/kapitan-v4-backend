<?php

use App\Http\Controllers\BarangayOfficialController;

Route::prefix('barangay-officials')
    ->middleware(['tenant.activated', 'hasPermission:manage barangay officials'])
    ->group(function () {
        Route::get('/positions', [BarangayOfficialController::class, 'positions']);
        Route::get('/', [BarangayOfficialController::class, 'index']);
        Route::post('/', [BarangayOfficialController::class, 'store']);
        Route::post('/{id}', [BarangayOfficialController::class, 'update']);
        Route::get('/{id}', [BarangayOfficialController::class, 'show']);
        Route::delete('/{id}', [BarangayOfficialController::class, 'destroy']);
        Route::put('/arrange', [BarangayOfficialController::class, 'arrangeOfficials']);
    });