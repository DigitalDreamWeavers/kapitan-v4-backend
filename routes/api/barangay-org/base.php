<?php

use App\Http\Controllers\BarangayOrg\BarangayProfileController;

Route::prefix('barangay-profiles')->group(function () {
    Route::get('/', [BarangayProfileController::class, 'index']);
    Route::get('/search', [BarangayProfileController::class, 'search']);
    Route::get('/provinces', [BarangayProfileController::class, 'provinces']);
    Route::get('/cities', [BarangayProfileController::class, 'cities']);
    Route::get('/barangays', [BarangayProfileController::class, 'barangays']);
});


Route::prefix('{tenant}')->middleware(['tenant.activated'])->group(function () {
    include base_path('routes/api/barangay-org/my-barangay.php');
    include base_path('routes/api/barangay-org/barangay-requests.php');
    include base_path('routes/api/barangay-org/barangay-events.php');
});