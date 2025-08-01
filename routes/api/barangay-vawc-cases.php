<?php

use App\Http\Controllers\BarangayVAWCCase\GenerateReports;
use App\Http\Controllers\BarangayVAWCController;


Route::group([
    'prefix' => 'barangay-vawc-cases',
    'middleware' => ['hasPermission:manage barangay cases', 'barangay.settings.init']
], function () {
    Route::get('{id}/basic-info', [BarangayVAWCController::class, 'basicInfo']);
    Route::get('{id}/case-details', [BarangayVAWCController::class, 'caseDetails']);
    Route::get('{id}/logs', [BarangayVAWCController::class, 'logs']);
    Route::get('{id}/edit', [BarangayVAWCController::class, 'edit']);
    Route::get('{id}/documents', [BarangayVAWCController::class, 'documents']);
    Route::get('{id}/complainant-contact-details', [BarangayVAWCController::class, 'complainantContactDetails']);
    Route::get('{id}/respondent-contact-details', [BarangayVAWCController::class, 'respondentContactDetails']);
    Route::post('/{id}/update-officers', [BarangayVAWCController::class, 'updateOfficers']);
    Route::get('/archives', [BarangayVAWCController::class, 'archives']);
    Route::get('/archives/{id}', [BarangayVAWCController::class, 'restore']);
    Route::get('/report', [BarangayVAWCController::class, 'report']);
    Route::post('/generate-reports', GenerateReports::class);

    Route::get('/', [BarangayVAWCController::class, 'index']);
    Route::get('/{id}', [BarangayVAWCController::class, 'show']);
    Route::post('/', [BarangayVAWCController::class, 'store']);
    Route::post('/{id}', [BarangayVAWCController::class, 'update']);
    Route::delete('/{id}', [BarangayVAWCController::class, 'destroy']);
});