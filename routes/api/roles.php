<?php

use App\Http\Controllers\RoleController;

Route::group(
    [
        'prefix' => 'roles',
        'middleware' => ['hasPermission:manage barangay roles']
    ],
    function () {
        Route::get('/', [RoleController::class, 'index']);
        Route::get('/{id}', [RoleController::class, 'show']);
        Route::post('/', [RoleController::class, 'store']);
        Route::post('/{id}', [RoleController::class, 'update']);
        Route::patch('/{id}', [RoleController::class, 'togglePermission']);
        Route::delete('/{id}', [RoleController::class, 'destroy']);
    }
);