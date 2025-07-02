<?php

use App\Http\Controllers\UserController;

Route::group(
    [
        'prefix' => 'users',
        'middleware' => ['hasPermission:manage barangay user accounts']
    ],
    function () {
        Route::get('/', [UserController::class, 'index']);
        Route::get('/{id}', [UserController::class, 'show']);
        Route::post('/', [UserController::class, 'store']);
        Route::post('/{id}', [UserController::class, 'update']);
        Route::delete('/{id}', [UserController::class, 'destroy']);
        Route::get('restore/{id}', [UserController::class, 'restore']);
    }
);