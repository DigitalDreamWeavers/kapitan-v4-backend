<?php

use App\Http\Controllers\Resident\GenerateReports;
use App\Http\Controllers\Resident\PetController;
use App\Http\Controllers\Resident\VotersController;
use App\Http\Controllers\ResidentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['hasPermission:manage barangay residents'])->group(function () {
    Route::get('/{id}/personal-info', [ResidentController::class, 'personalInfo']);
    Route::get('/{id}/basic-info', [ResidentController::class, 'basicInfo']);
    Route::get('/{id}/logs', [ResidentController::class, 'logs']);
    Route::get('/{id}/relatives', [ResidentController::class, 'relatives']);
    Route::get('/{id}/documents', [ResidentController::class, 'documents']);
    Route::get('/{id}/cases', [ResidentController::class, 'cases']);
    Route::get('/locations', [ResidentController::class, 'locations']);
    Route::get('/{id}/edit', [ResidentController::class, 'edit']);

    Route::resource('residents', ResidentController::class);
    Route::post('residents/check', [ResidentController::class, 'checkExistingResident']);
    Route::get('residents/activities/{id}', [ResidentController::class, 'activities']);

    //voters
    Route::post('residents/voters', VotersController::class);

    //pets
    Route::resource('residents/pets', PetController::class)->except(['index']);
    Route::get('residents/{resident}/pets', [PetController::class, 'index']);

    //Generating reports
    Route::post('residents/generate-reports', GenerateReports::class);


    //test sms
    Route::post('residents/sms', [ResidentController::class, 'sendBarangaySms']);
});
