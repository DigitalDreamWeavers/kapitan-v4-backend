<?php

namespace App\Http\Controllers\SMS;

use App\Http\Controllers\Controller;
use App\Jobs\SendBarangaySmsJob;
use App\Rules\ValidPhoneNumber;
use App\Services\TxtBoxSmsService;
use Illuminate\Http\Request;

class SmsController extends Controller
{

    public function sendBarangaySms(TxtBoxSmsService $sms, Request $request)
    {

        $validated = $request->validate([
            'contact_number' => ['required', new ValidPhoneNumber],
            'message' => 'required',
            'recipient' => 'required'
        ]);
        return $sms->send($validated['contact_number'], $validated['message'], $validated['recipient'], 'barangay');
    }


    public function sendBulkBarangaySms(Request $request)
    {

        $validated = $request->validate([
            'contact_number' => 'required|array',
            'contact_number.*' => 'required|string',
            'message' => 'required|string'
        ]);
        SendBarangaySmsJob::dispatch($validated['contact_number'], $validated['message']);

        return response()->json([
            'status' => 'queued',
            'message' => 'Bulk SMS is being processed in the background.'
        ]);
    }
}
