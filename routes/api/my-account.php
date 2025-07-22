<?php 

use App\Http\Controllers\MyAccountController;
Route::prefix('my-account')->group(function () {
    Route::get('/', [MyAccountController::class, 'index']);
    Route::post('/update-profile', [MyAccountController::class, 'updateProfile']);
    Route::post('/update-password', [MyAccountController::class, 'updatePassword']);
    Route::post('/update-avatar', [MyAccountController::class, 'updateAvatar']);
});