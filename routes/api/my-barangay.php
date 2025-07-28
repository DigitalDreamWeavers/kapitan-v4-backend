<?php

use App\Http\Controllers\MyBarangayController;

Route::prefix('my-barangay')->group(function () {
    Route::get('/puroks', [MyBarangayController::class, 'getPuroks']);
    Route::get('/streets', [MyBarangayController::class, 'getStreets']);
    Route::get('/business-types', [MyBarangayController::class, 'getBusinessTypes']);
    Route::get('/officials', [MyBarangayController::class, 'getOfficials']);
    Route::get('/accounts', [MyBarangayController::class, 'getAccounts']);
    Route::get('/document-types', [MyBarangayController::class, 'getDocumentTypes']);
    Route::get('/case-types', [MyBarangayController::class, 'getCaseTypes']);
    Route::get('/case-officers', [MyBarangayController::class, 'getCaseOfficers']);
    Route::get('/case-members', [MyBarangayController::class, 'getCaseMembers']);
    Route::get('/', [MyBarangayController::class, 'index']);
    Route::post('/update-profile', [MyBarangayController::class, 'updateProfile'])->middleware('hasPermission:manage barangay profile');
    Route::get('/roles', [MyBarangayController::class, 'getRoles'])->middleware('hasPermission:manage barangay user accounts');
    Route::get('/positions', [MyBarangayController::class, 'positions']);
    Route::get('/upcoming-events', [MyBarangayController::class, 'upcomingEvents']);
});