<?php 

use App\Http\Controllers\NotificationController;
Route::prefix('notifications')->group(function() {
    Route::get('/{id}', [NotificationController::class, 'view']);
    Route::delete('/{id}', [NotificationController::class, 'destroy']);
    Route::get('/', [NotificationController::class, 'index']);

    Route::prefix('count')->group(function() {
        Route::get('/unread', [NotificationController::class, 'getUnreadCount']);
        Route::get('/read', [NotificationController::class, 'getReadCount']);
    });
});