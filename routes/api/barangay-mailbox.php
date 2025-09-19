<?php

use App\Http\Controllers\MailBoxController;

Route::prefix('barangay-mailbox')
    ->middleware('hasPermission:manage barangay emails')
    ->group(
        function () {
            Route::post('/initialized', [MailBoxController::class, 'initialized']);
            Route::post('/compose', [MailBoxController::class, 'compose']);
            Route::get('/folders', [MailBoxController::class, 'getFolderList']);
            Route::get('/folders/{folderPath}', [MailBoxController::class, 'getFolderMessages']);
            Route::get('/folders/{folderPath}/{messageId}', [MailBoxController::class, 'getMessage']);
            Route::post('/folders/{folderPath}/{messageId}', [MailBoxController::class, 'reply']);
            Route::post('/folders/{folderPath}/{messageId}/forward', [MailBoxController::class, 'forward']);
            Route::post('/folders/{folderPath}/{messageId}/move', [MailBoxController::class, 'moveMessage']);
            Route::delete('/folders/{folderPath}/{messageId}', [MailBoxController::class, 'deleteMessage']);
        }
    );
