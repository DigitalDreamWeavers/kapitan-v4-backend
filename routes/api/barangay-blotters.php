<?php

use App\Http\Controllers\BarangayBlotterController;

Route::group([
    'prefix' => 'barangay-blotters',
    'middleware' => ['hasPermission:manage barangay blotters', 'barangay.settings.init']
], function () {
    Route::get('/', [BarangayBlotterController::class, 'index']);
    Route::get('/{id}', [BarangayBlotterController::class, 'show']);
    Route::post('/', [BarangayBlotterController::class, 'store']);
    Route::post('/{id}', [BarangayBlotterController::class, 'update']);
    Route::delete('/{id}', [BarangayBlotterController::class, 'destroy']);
});