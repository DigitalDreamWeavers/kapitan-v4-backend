<?php

use App\Http\Controllers\NotificationController;
Route::prefix('notifications')->group(function () {
    Route::get('/', [NotificationController::class, 'index']);
    Route::post('/clear', [NotificationController::class, 'clearNotifications']);
    Route::post('/mark-all-as-read', [NotificationController::class, 'markAllAsRead']);
    Route::get('/{id}', [NotificationController::class, 'view']);
    Route::delete('/{id}', [NotificationController::class, 'destroy']);

    Route::prefix('count')->group(function () {
        Route::get('/unread', [NotificationController::class, 'getUnreadCount']);
        Route::get('/read', [NotificationController::class, 'getReadCount']);
    });
});