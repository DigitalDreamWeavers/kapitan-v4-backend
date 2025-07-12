<?php

use App\Http\Controllers\EstablishmentController;

Route::group(['prefix' => 'establishments', 'middleware' => 'hasPermission:manage barangay establishments'], function () {
    Route::get('/puroks', [EstablishmentController::class, 'getPuroks']);
    Route::get('/streets', [EstablishmentController::class, 'getStreets']);
    Route::get('/{id}/establishment-contact-details', [EstablishmentController::class, 'establishmentContactDetails']);
    Route::get('/{id}/owner-contact-info', [EstablishmentController::class, 'ownerContactInfo']);
    Route::get('/{id}/edit', [EstablishmentController::class, 'edit']);
    Route::get('/{id}/basic-info', [EstablishmentController::class, 'basicInfo']);
    Route::get('/{id}/business-info', [EstablishmentController::class, 'businessInfo']);
    Route::get('/{id}/logs', [EstablishmentController::class, 'logs']);

    Route::get('/', [EstablishmentController::class, 'index']);
    Route::get('/{id}', [EstablishmentController::class, 'show']);
    Route::post('/', [EstablishmentController::class, 'store']);
    Route::post('/{id}', [EstablishmentController::class, 'update']);
    Route::delete('/{id}', [EstablishmentController::class, 'destroy']);
});