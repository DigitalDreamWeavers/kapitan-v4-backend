<?php

namespace App\Http\Controllers\SMS;

use App\Http\Controllers\Controller;
use App\Http\Resources\SMS\SmsTransactionHistoryResource;
use App\Models\SmsTransactionHistory;
use Illuminate\Http\Request;

class SmsTransactionHistoryController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $sms = SmsTransactionHistory::where('barangay_id', tenant('barangay_id'))->paginate(10);
        return SmsTransactionHistoryResource::collection($sms);
    }
}
