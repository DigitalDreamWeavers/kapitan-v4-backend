<?php

use App\Http\Controllers\BarangayCase\GenerateReports;
use App\Http\Controllers\BarangayCaseController;


Route::group([
    'prefix' => 'barangay-cases',
    'middleware' => ['hasPermission:manage barangay cases', 'barangay.settings.init']
], function () {
    Route::get('{id}/basic-info', [BarangayCaseController::class, 'basicInfo']);
    Route::get('{id}/case-details', [BarangayCaseController::class, 'caseDetails']);
    Route::get('{id}/logs', [BarangayCaseController::class, 'logs']);
    Route::get('{id}/edit', [BarangayCaseController::class, 'edit']);
    Route::get('{id}/documents', [BarangayCaseController::class, 'documents']);
    Route::get('{id}/complainant-contact-details', [BarangayCaseController::class, 'complainantContactDetails']);
    Route::get('{id}/respondent-contact-details', [BarangayCaseController::class, 'respondentContactDetails']);
    Route::post('/{id}/update-officers', [BarangayCaseController::class, 'updateOfficers']);
    Route::get('/archives', [BarangayCaseController::class, 'archives']);
    Route::get('/archives/{id}', [BarangayCaseController::class, 'restore']);
    Route::get('/report', [BarangayCaseController::class, 'report']);
    Route::post('/generate-reports', GenerateReports::class);

    Route::get('/', [BarangayCaseController::class, 'index']);
    Route::get('/{id}', [BarangayCaseController::class, 'show']);
    Route::post('/', [BarangayCaseController::class, 'store']);
    Route::post('/{id}', [BarangayCaseController::class, 'update']);
    Route::delete('/{id}', [BarangayCaseController::class, 'destroy']);
});