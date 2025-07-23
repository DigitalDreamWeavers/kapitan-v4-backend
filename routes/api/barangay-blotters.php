<?php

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
    Route::get('/onsite', [BarangayBlotterController::class, 'onSite']);
    Route::get('/online', [BarangayBlotterController::class, 'onLine']);

    Route::get('/', [BarangayBlotterController::class, 'index']);
    Route::get('/{id}', [BarangayBlotterController::class, 'show']);
    Route::post('/', [BarangayBlotterController::class, 'store']);
    Route::post('/{id}', [BarangayBlotterController::class, 'update']);
    Route::delete('/{id}', [BarangayBlotterController::class, 'destroy']);
});