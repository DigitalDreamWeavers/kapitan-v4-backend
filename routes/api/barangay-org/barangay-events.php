<?php

use App\Http\Controllers\BarangayOrg\BarangayEventController;

Route::prefix('barangay-events')->group(function () {
    Route::get('/', [BarangayEventController::class, 'index']);
});