<?php

use App\Http\Controllers\ChatController;
Route::prefix('chats')->group(function () {
    Route::post('/', [ChatController::class, 'handle']);
});