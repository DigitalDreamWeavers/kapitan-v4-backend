<?php

use App\Http\Controllers\Document\DocumentReportController;
use Illuminate\Support\Facades\Route;

Route::middleware(['hasPermission:manage barangay residents'])->group(
    function () {
        Route::resource('document/report', DocumentReportController::class)->only(['index', 'destroy']);
    }
);
