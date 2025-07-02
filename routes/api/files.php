<?php

use App\Http\Controllers\FileController;

Route::group(['prefix' => 'files', 'middleware' => 'drive.roots.init'], function () {
    Route::post('/', [FileController::class, 'store']);
    Route::get('/{id}', [FileController::class, 'show']);
    Route::put('/{id}', [FileController::class, 'update']);
    Route::delete('/{id}', [FileController::class, 'destroy']);
});