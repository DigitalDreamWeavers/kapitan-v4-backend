<?php

use App\Http\Controllers\BarangayCaseSettingController;

// Barangay Case Settings
Route::group([
    'prefix' => 'barangay-case-settings',
    'middleware' => ['hasPermission:manage barangay case setting', 'barangay.settings.init']
], function () {
    Route::get('/', [BarangayCaseSettingController::class, 'index']);
    Route::post('/', [BarangayCaseSettingController::class, 'update']);
    Route::post('/update-header-border', [BarangayCaseSettingController::class, 'updateHeaderBorder']);
});