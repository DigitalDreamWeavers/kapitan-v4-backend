<?php

use App\Http\Controllers\BuildingController;

Route::group(['prefix' => 'buildings', 'middleware' => 'hasPermission:manage barangay buildings'], function () {
    Route::get('/', [BuildingController::class, 'index']);
    Route::get('/{id}', [BuildingController::class, 'show']);
    Route::post('/', [BuildingController::class, 'store']);
    Route::post('/{id}', [BuildingController::class, 'update']);
    Route::delete('/{id}', [BuildingController::class, 'destroy']);
});