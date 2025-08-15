<?php
// removable to must be moved to pulitikaph
use App\Http\Controllers\BarangayContentController;
Route::prefix('barangay-contents')->middleware(['hasPermission:manage barangay profile'])->group(function () {
    Route::get('/contents', [BarangayContentController::class, 'contents']);
    Route::get('/introduction', [BarangayContentController::class, 'introduction']);
    Route::get('/chairman-message', [BarangayContentController::class, 'chairmanMessage']);
    Route::get('/history-heritage', [BarangayContentController::class, 'historyHeritage']);
    Route::get('/quick-facts', [BarangayContentController::class, 'quickFacts']);
    Route::get('/notice-boards', [BarangayContentController::class, 'noticeBoards']);
    Route::get('/trivia', [BarangayContentController::class, 'trivia']);
    Route::get('/trivias', [BarangayContentController::class, 'trivias']);
    Route::get('/tourists-spots', [BarangayContentController::class, 'touristsSpots']);
    Route::get('/news', [BarangayContentController::class, 'news']);
    Route::get('/socials', [BarangayContentController::class, 'socials']);
    Route::get('/adjacent-locations', [BarangayContentController::class, 'adjacentLocations']);
    Route::get('/facilities', [BarangayContentController::class, 'facilities']);
    Route::get('/location-and-physical-features', [BarangayContentController::class, 'locationAndPhysicalFeatures']);
    Route::post('/', [BarangayContentController::class, 'update']);
});