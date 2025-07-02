<?php

use App\Http\Controllers\FolderController;

Route::group(['prefix' => 'folders', 'middleware' => 'drive.roots.init'], function () {
    Route::get('/', [FolderController::class, 'index']);
    Route::get('/{id}', [FolderController::class, 'show']);
    Route::post('/', [FolderController::class, 'store']);
    Route::put('/{id}', [FolderController::class, 'update']);
    Route::delete('/{id}', [FolderController::class, 'destroy']);

});