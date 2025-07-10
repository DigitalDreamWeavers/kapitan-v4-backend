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
    Route::get('/officials', [BarangayCaseSettingController::class, 'officials']);
    Route::get('/case-members', [BarangayCaseSettingController::class, 'caseMembers']);
    Route::get('/case-officers', [BarangayCaseSettingController::class, 'caseOfficers']);
});