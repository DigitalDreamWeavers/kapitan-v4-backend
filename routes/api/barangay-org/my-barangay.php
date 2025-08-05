<?php

use App\Http\Controllers\BarangayOrg\MyBarangayController;


Route::prefix('my-barangay')->group(function () {
    Route::get('/puroks', [MyBarangayController::class, 'getPuroks']);
    Route::get('/streets', [MyBarangayController::class, 'getStreets']);
    Route::get('/document-templates', [MyBarangayController::class, 'getDocumentTemplates']);
    Route::get('/officials', [MyBarangayController::class, 'officials']);
    Route::get('/contents', [MyBarangayController::class, 'contents']);
    Route::get('/chairman-message', [MyBarangayController::class, 'chairmanMessage']);
    Route::get('/history-heritage', [MyBarangayController::class, 'historyHeritage']);
    Route::get('/quick-facts', [MyBarangayController::class, 'quickFacts']);
    Route::get('/notice-boards', [MyBarangayController::class, 'noticeBoards']);
    Route::get('/trivia', [MyBarangayController::class, 'trivia']);
    Route::get('/tourists-spots', [MyBarangayController::class, 'touristsSpots']);
    Route::get('/news', [MyBarangayController::class, 'news']);
    Route::get('/establishments', [MyBarangayController::class, 'establishments']);
    Route::get('/socials', [MyBarangayController::class, 'socials']);
    Route::get('/adjacent-locations', [MyBarangayController::class, 'adjacentLocations']);
    Route::post('/feedback', [MyBarangayController::class, 'sendFeedback']);
    Route::get('/', [MyBarangayController::class, 'index']);
});