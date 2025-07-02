<?php
use App\Http\Controllers\BarangayCaseOfficerController;

Route::group(['prefix' => 'barangay-case-officers', 'middleware' => 'hasPermission:manage barangay case officers'], function () {
    Route::get('/', [BarangayCaseOfficerController::class, 'index']);
    Route::get('/{id}', [BarangayCaseOfficerController::class, 'show']);
    Route::post('/', [BarangayCaseOfficerController::class, 'store']);
    Route::put('/{id}', [BarangayCaseOfficerController::class, 'update']);
    Route::delete('/{id}', [BarangayCaseOfficerController::class, 'destroy']);
});