<?php
use App\Http\Controllers\BarangayCaseMemberController;

Route::group(['prefix' => 'barangay-case-members', 'middleware' => 'hasPermission:manage barangay case members'], function () {
    Route::get('/', [BarangayCaseMemberController::class, 'index']);
    Route::get('/{id}', [BarangayCaseMemberController::class, 'show']);
    Route::post('/', [BarangayCaseMemberController::class, 'store']);
    Route::put('/{id}', [BarangayCaseMemberController::class, 'update']);
    Route::delete('/{id}', [BarangayCaseMemberController::class, 'destroy']);
});