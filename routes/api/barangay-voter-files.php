<?php

use App\Http\Controllers\BarangayVoterFileController;
Route::prefix('barangay-voter-files')
    ->middleware('hasPermission:manage barangay voter files')
    ->group(function () {
        Route::get('/', [BarangayVoterFileController::class, 'index']);
        Route::post('/', [BarangayVoterFileController::class, 'store']);
        Route::delete('/{id}', [BarangayVoterFileController::class, 'destroy']);
    });