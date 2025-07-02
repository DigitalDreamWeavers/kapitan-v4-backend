<?php

use App\Http\Controllers\BarangayBusinessTypeController;

Route::group(['prefix' => 'business-types', 'middleware' => 'hasPermission:manage barangay business types'], function () {
    Route::get('/', [BarangayBusinessTypeController::class, 'index']);
    Route::post('/', [BarangayBusinessTypeController::class, 'store']);
    Route::get('/{id}', [BarangayBusinessTypeController::class, 'show']);
    Route::put('/{id}', [BarangayBusinessTypeController::class, 'update']);
    Route::delete('/{id}', [BarangayBusinessTypeController::class, 'destroy']);

});