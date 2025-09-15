<?php

use App\Http\Controllers\GeneratedReports;
use Illuminate\Support\Facades\Route;

Route::prefix('generated-reports')
    ->group(function () {

        Route::get('/history', [GeneratedReports::class, 'index']);
    });
