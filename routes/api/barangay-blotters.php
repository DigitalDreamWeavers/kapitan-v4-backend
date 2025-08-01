<?php

use App\Http\Controllers\BarangayBlotter\GenerateReports;
use App\Http\Controllers\BarangayBlotterController;

Route::group([
    'prefix' => 'barangay-blotters',
    'middleware' => ['hasPermission:manage barangay blotters', 'barangay.settings.init']
], function () {
    Route::get('{id}/basic-info', [BarangayBlotterController::class, 'basicInfo']);
    Route::get('{id}/blotter-details', [BarangayBlotterController::class, 'blotterDetails']);
    Route::get('{id}/logs', [BarangayBlotterController::class, 'logs']);
    Route::get('{id}/edit', [BarangayBlotterController::class, 'edit']);
    Route::get('{id}/complainant-contact-details', [BarangayBlotterController::class, 'complainantContactDetails']);
    Route::get('{id}/respondent-contact-details', [BarangayBlotterController::class, 'respondentContactDetails']);
    Route::patch('{id}/approve', [BarangayBlotterController::class, 'approve']);
    Route::get('/archives', [BarangayBlotterController::class, 'archives']);
    Route::get('/archives/{id}', [BarangayBlotterController::class, 'restore']);
    Route::get('/report', [BarangayBlotterController::class, 'report']);
    Route::post('/generate-reports', GenerateReports::class);

    Route::get('/', [BarangayBlotterController::class, 'index']);
    Route::get('/{id}', [BarangayBlotterController::class, 'show']);
    Route::post('/', [BarangayBlotterController::class, 'store']);
    Route::post('/{id}', [BarangayBlotterController::class, 'update']);
    Route::delete('/{id}', [BarangayBlotterController::class, 'destroy']);
});