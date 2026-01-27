<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;

Route::post('/login', [AuthController::class, 'login']);

Route::group(
    [
        'prefix' => 'users',
        'middleware' => ['hasPermission:manage barangay user accounts']
    ],
    function () {
        Route::get('/', [UserController::class, 'index']);
        Route::get('/{id}', [UserController::class, 'show']);
        Route::get('/{id}/basic-info', [UserController::class, 'basicInfo']);
        Route::get('/{id}/personal-info', [UserController::class, 'personalInfo']);
        Route::get('/{id}/roles-permissions', [UserController::class, 'rolesPermissions']);
        Route::get('/{id}/logs', [UserController::class, 'logs']);
        Route::post('/', [UserController::class, 'store']);
        Route::post('/{id}', [UserController::class, 'update']);
        Route::delete('/{id}', [UserController::class, 'destroy']);
        Route::get('restore/{id}', [UserController::class, 'restore']);
    }
);