<?php

use App\Http\Controllers\BarangayAiTransactionController;



Route::prefix('barangay-ai-transactions')->group(function () {
    Route::get('/', BarangayAiTransactionController::class);
});