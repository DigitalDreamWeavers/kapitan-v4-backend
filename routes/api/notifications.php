<?php 

use App\Http\Controllers\NotificationController;
Route::prefix('notifications')->group(function() {
    Route::get('/', [NotificationController::class, 'index']);
    Route::get('/{id}', [NotificationController::class, 'view']);
    Route::delete('/{id}', [NotificationController::class, 'destroy']);
});