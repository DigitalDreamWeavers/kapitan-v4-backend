<?php

use App\Http\Controllers\Building\GenerateReports;
use App\Http\Controllers\BuildingController;

Route::group(['prefix' => 'buildings', 'middleware' => 'hasPermission:manage barangay buildings'], function () {
    Route::get('/{id}/owner-contact-info', [BuildingController::class, 'ownerContactInfo']);
    Route::get('/{id}/edit', [BuildingController::class, 'edit']);
    Route::get('/{id}/basic-info', [BuildingController::class, 'basicInfo']);
    Route::get('/{id}/building-info', [BuildingController::class, 'buildingInfo']);
    Route::get('/{id}/logs', [BuildingController::class, 'logs']);
    Route::get('/{id}/documents', [BuildingController::class, 'documents']);
    Route::get('/{id}/attachments', [BuildingController::class, 'attachments']);
    Route::get('/generated-docs', [BuildingController::class, 'generatedDocs']);
    Route::get('/archives', [BuildingController::class, 'archives']);
    Route::get('/archives/{id}', [BuildingController::class, 'restore']);
    Route::get('/report', [BuildingController::class, 'report']);
    Route::post('/generate-reports', GenerateReports::class);

    Route::get('/', [BuildingController::class, 'index']);
    Route::get('/{id}', [BuildingController::class, 'show']);
    Route::post('/', [BuildingController::class, 'store']);
    Route::post('/{id}', [BuildingController::class, 'update']);
    Route::delete('/{id}', [BuildingController::class, 'destroy']);
});