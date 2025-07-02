<?php

use App\Http\Controllers\EstablishmentController;

Route::group(['prefix' => 'establishments', 'middleware' => 'hasPermission:manage barangay establishments'], function () {
    Route::get('/', [EstablishmentController::class, 'index']);
    Route::get('/{id}', [EstablishmentController::class, 'show']);
    Route::post('/', [EstablishmentController::class, 'store']);
    Route::post('/{id}', [EstablishmentController::class, 'update']);
    Route::delete('/{id}', [EstablishmentController::class, 'destroy']);
});