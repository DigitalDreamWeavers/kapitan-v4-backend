<?php

use App\Http\Controllers\Establishment\GenerateReports;
use App\Http\Controllers\EstablishmentController;

Route::group(['prefix' => 'establishments', 'middleware' => 'hasPermission:manage barangay establishments'], function () {
    Route::get('/{id}/establishment-contact-details', [EstablishmentController::class, 'establishmentContactDetails']);
    Route::get('/{id}/owner-contact-info', [EstablishmentController::class, 'ownerContactInfo']);
    Route::get('/{id}/edit', [EstablishmentController::class, 'edit']);
    Route::get('/{id}/basic-info', [EstablishmentController::class, 'basicInfo']);
    Route::get('/{id}/business-info', [EstablishmentController::class, 'businessInfo']);
    Route::get('/{id}/logs', [EstablishmentController::class, 'logs']);
    Route::get('/{id}/documents', [EstablishmentController::class, 'documents']);
    Route::get('/{id}/attachments', [EstablishmentController::class, 'attachments']);
    Route::get('/generated-docs', [EstablishmentController::class, 'generatedDocs']);
    Route::get('/archives', [EstablishmentController::class, 'archives']);
    Route::get('/archives/{id}', [EstablishmentController::class, 'restore']);
    Route::get('/report', [EstablishmentController::class, 'report']);
    Route::post('/generate-reports', GenerateReports::class);

    Route::get('/', [EstablishmentController::class, 'index']);
    Route::get('/{id}', [EstablishmentController::class, 'show']);
    Route::post('/', [EstablishmentController::class, 'store']);
    Route::post('/{id}', [EstablishmentController::class, 'update']);
    Route::delete('/{id}', [EstablishmentController::class, 'destroy']);
});