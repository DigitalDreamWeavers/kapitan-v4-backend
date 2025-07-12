<?php


use App\Http\Controllers\SMS\SmsController;
use App\Http\Controllers\SMS\SmsTransactionHistoryController;
use Illuminate\Support\Facades\Route;

Route::middleware(['hasPermission:manage barangay residents'])->group(function () {

    Route::post('sms/send-one', [SmsController::class, 'sendBarangaySms']);
    Route::post('sms/send-bulk', [SmsController::class, ' sendBulkBarangaySms']);

    // sms transaction
    Route::get('sms/sms-transaction-history', SmsTransactionHistoryController::class);
});
