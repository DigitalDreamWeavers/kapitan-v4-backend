<?php

use App\Http\Controllers\ChatAIController;
Route::prefix('chats')->group(function () {
    Route::post('/', [ChatAIController::class, 'handle']);
});