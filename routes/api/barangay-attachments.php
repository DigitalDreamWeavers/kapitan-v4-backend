<?php

use App\Http\Controllers\BarangayAttachmentController;

Route::prefix('barangay-attachments')->group(function () {
    Route::get('/', [BarangayAttachmentController::class, 'index']);
    Route::post('/upload', [BarangayAttachmentController::class, 'upload']);
    Route::delete('/{id}', [BarangayAttachmentController::class, 'destroy']);
});