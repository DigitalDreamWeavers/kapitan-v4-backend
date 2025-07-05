<?php

use App\Http\Controllers\ResidentController;


Route::prefix('residents')->middleware(['hasPermission:manage barangay residents'])->group(function () {
    Route::get('/{id}/personal-info', [ResidentController::class, 'personalInfo']);
    Route::get('/{id}/basic-info', [ResidentController::class, 'basicInfo']);
    Route::get('/{id}/logs', [ResidentController::class, 'logs']);
    Route::get('/{id}/relatives', [ResidentController::class, 'relatives']);
    Route::get('/{id}/documents', [ResidentController::class, 'documents']);
    Route::get('/{id}/cases', [ResidentController::class, 'cases']);
    Route::get('/locations', [ResidentController::class, 'locations']);
    Route::get('/{id}/edit', [ResidentController::class, 'edit']);

    Route::get('/', [ResidentController::class, 'index']);
    Route::get('/{id}', [ResidentController::class, 'show']);
    Route::post('/', [ResidentController::class, 'store']);
    Route::post('/check', [ResidentController::class, 'checkExistingResident']);
    Route::post('/{id}', [ResidentController::class, 'update']);
    Route::delete('/{id}', [ResidentController::class, 'destroy']);
    Route::get('/activities/{id}', [ResidentController::class, 'activities']);

    // Add more tenant-specific routes here
});