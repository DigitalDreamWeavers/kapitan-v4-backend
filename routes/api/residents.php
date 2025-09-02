<?php

use App\Http\Controllers\Resident\GenerateReports;
use App\Http\Controllers\Resident\PetController;
use App\Http\Controllers\Resident\ResidentAssistance;
use App\Http\Controllers\Resident\VotersController;
use App\Http\Controllers\ResidentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['hasPermission:manage barangay residents'])->group(function () {

    Route::resource('residents', ResidentController::class)->except(['update', 'show']);
    Route::prefix(
        'residents'
    )->group(function () {
        //voters
        Route::post('/mark-voter', VotersController::class);

        //pets
        Route::group(['prefix' => '{id}'], function () {
            Route::resource('/pets', PetController::class)->except(['update']);
            Route::post('/pets/{pet}', [PetController::class, 'update']);
        });

        Route::group(['prefix' => '{id}'], function () {
            Route::resource('/assistances', ResidentAssistance::class)->except(['update']);
            Route::post('/assistances/{pet}', [ResidentAssistance::class, 'update']);
        });

        //Generating reports
        Route::post('/generate-reports', GenerateReports::class);

        //resident details
        Route::get('{id}/contact-info', [ResidentController::class, 'contactInfo']);
        Route::get('{id}/emergency-contact', [ResidentController::class, 'emergencyContact']);
        Route::get('/{id}/personal-info', [ResidentController::class, 'personalInfo']);
        Route::get('/{id}/basic-info', [ResidentController::class, 'basicInfo']);
        Route::get('/{id}/logs', [ResidentController::class, 'logs']);
        Route::get('/{id}/relatives', [ResidentController::class, 'relatives']);
        Route::get('/{id}/documents', [ResidentController::class, 'documents']);
        Route::get('/{id}/cases', [ResidentController::class, 'cases']);
        Route::post('/{id}/confirm-case/{caseId}', [ResidentController::class, 'confirmCase']);
        Route::post('/{id}/mismatch-case/{caseId}', [ResidentController::class, 'mismatchCase']);
        Route::get('/locations', [ResidentController::class, 'locations']);
        Route::get('/{id}/edit', [ResidentController::class, 'edit']);
        Route::post('/check', [ResidentController::class, 'checkExistingResident']);
        Route::get('/activities/{id}', [ResidentController::class, 'activities']);
        Route::get('/{id}/attachments', [ResidentController::class, 'attachments']);
        Route::get('/{id}/relatives', [ResidentController::class, 'relatives']);
        Route::post('/{id}/relatives', [ResidentController::class, 'storeRelatives']);
        Route::delete('/{id}/relatives/{relativeId}', [ResidentController::class, 'removeRelative']);
        Route::get('/generated-docs', [ResidentController::class, 'generatedDocs']);
        Route::get('/generated-ids', [ResidentController::class, 'generatedIdentifications']);
        Route::get('/report', [ResidentController::class, 'report']);
        Route::get('/archives', [ResidentController::class, 'archives']);
        Route::get('/archives/{id}', [ResidentController::class, 'restore']);
        Route::post('/{id}', [ResidentController::class, 'update']);
    });
});
