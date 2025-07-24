<?php

use App\Http\Controllers\BarangayOrg\BarangayBlotterController;
use App\Http\Controllers\BarangayOrg\BarangayDocumentRequestController;
Route::prefix('barangay-requests')->group(function () {
    Route::post('documents', [BarangayDocumentRequestController::class, 'store']);
     Route::post('blotters', [BarangayBlotterController::class, 'store']);
});