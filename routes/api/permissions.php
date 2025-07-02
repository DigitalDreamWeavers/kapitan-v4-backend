<?php

use App\Http\Controllers\PermissionController;

Route::prefix('permissions')->middleware(['hasPermission:manage barangay permissions'])->group(function () {
    Route::get('/', [PermissionController::class, 'index']);
});