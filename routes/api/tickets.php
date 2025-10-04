<?php

use App\Http\Controllers\TicketController;

Route::prefix('tickets')->group(function () {
    Route::get('/', [TicketController::class, 'index']);
    Route::post('/', [TicketController::class, 'store']);
    Route::get('/{id}', [TicketController::class, 'show']);
    Route::post('/{id}/comments', [TicketController::class, 'addComment']);
});
