<?php

namespace App\Services;

use App\Models\BarangayProfile;
use App\Models\SmsTransactionHistory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TxtBoxSmsService
{
    public function send(string $recipient, string $message, $to, string $sender = 'barangay')
    {
        $config = config("services.txtbox.{$sender}");
        $barangayId = tenant('barangay_id') ?? '0000';

        if (!$config) {
            throw new \Exception("SMS config for sender '{$sender}' not found.");
        }

        $barangay = BarangayProfile::select('id', 'sms_credits')->where('barangay_id', $barangayId)->first();

        if (!$barangay) {
            throw new \Exception("Barangay profile not found.");
        }

        $credits = round((mb_strlen($message) / 150) * 0.40, 2);

        if ($credits > $barangay->sms_credits) {
            return response()->json([
                'message' => 'Insufficient SMS credits. Please add more credits.'
            ], 422);
        }
        $total = $barangay->sms_credits - $credits;
        $payload = [
            'message' => $message,
            'number' => $recipient,
        ];

        Log::info('TxtBox Request', [
            'url' => $config['url'],
            'payload' => $payload,
        ]);

        $response = Http::withHeaders([
            'X-TXTBOX-Auth' => $config['api_key'],
        ])->asForm()->post($config['url'], $payload);

        $monthYear = now()->format('mY');
        $existingCount = SmsTransactionHistory::where('name', 'like', "SMSTRNSCT-{$monthYear}{$barangayId}-%")->count();
        $increment = str_pad($existingCount + 1, 3, '0', STR_PAD_LEFT);
        $transactionName = "SMSTRNSCT-{$monthYear}{$barangayId}-{$increment}";
        $status = $response->successful() ? 'Approved' : 'Failed';

        DB::transaction(function () use ($barangay, $barangayId, $total, $credits, $transactionName, $status, $message, $to, $recipient) {
            $barangay->update(['sms_credits' => $total]);

            SmsTransactionHistory::create([
                'name' => $transactionName,
                'credit_amount' => $credits,
                'status' => $status,
                'initiated_by' => auth()->user()?->username ?? 'System',
                'message' => $message,
                'recipient' => "{$to}({$recipient})",
                'barangay_id' => $barangayId,
            ]);
        });

        if (!$response->successful()) {
            return response()->json([
                'message' => 'Failed to send SMS. Please contact your admin.'
            ], 500);
        }

        return $response->json();
    }

    public function sendPrimex(string $recipient, string $message, string $sender = 'barangay')
    {
        $config = config("services.txtbox.{$sender}");


        if (!$config) {
            throw new \Exception("SMS config for sender '{$sender}' not found.");
        }

        $payload = [
            'message' => $message,
            'number' => $recipient,
        ];

        Log::info('TxtBox Request', [
            'url' => $config['url'],
            'payload' => $payload,
        ]);

        $response = Http::withHeaders([
            'X-TXTBOX-Auth' => $config['api_key'],
        ])->asForm()->post($config['url'], $payload);

        if (!$response->successful()) {
            return response()->json([
                'message' => 'Failed to send SMS. Please contact your admin.'
            ], 500);
        }

        return $response->json();
    }


    public function sendBulk(array $recipients, string $message, string $sender = 'barangay')
    {
        $config = config("services.txtbox.{$sender}");

        $barangayId = tenant('barangay_id') ?? '0000';




        if (!$config) {
            throw new \Exception("SMS config for sender '{$sender}' not found.");
        }

        $barangay = BarangayProfile::select('sms_credits')->where('barangay_id', $barangayId)->first();
        if (!$barangay) {
            throw new \Exception("Barangay profile not found.");
        }

        $monthYear = now()->format('mY');
        $timestampPrefix = now()->format('YmdHisv');

        $responses = [];
        $histories = [];
        $username = auth()->user()?->username ?? 'System';
        $costPerRecipient = round((strlen($message) / 150) * 0.40, 2);

        foreach ($recipients as $index => $recipient) {



            if ($costPerRecipient > $barangay->sms_credits) {
                return response()->json([
                    'message' => 'Insufficient SMS credits. Please add more credits.'
                ], 422);
            }
            $total = $barangay->sms_credits - $costPerRecipient;
            $payload = [
                'message' => $message,
                'number' => $recipient,
            ];

            Log::info('TxtBox Bulk Request', [
                'url' => $config['url'],
                'payload' => $payload,
            ]);

            $response = Http::withHeaders([
                'X-TXTBOX-Auth' => $config['api_key'],
            ])->asForm()->post($config['url'], $payload);

            $status = $response->successful() ? 'Approved' : 'Failed';
            $responses[$recipient] = $response->json();

            // ensuring that transaction number is unique
            $transactionName = "SMSTRNSCT-{$monthYear}{$barangayId}-{$timestampPrefix}-{$index}";

            $histories[] = [
                'name' => $transactionName,
                'credit_amount' => $costPerRecipient,
                'status' => $status,
                'initiated_by' => $username,
                'message' => $message,
                'barangay_id' => $barangayId,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::transaction(function () use ($barangay, $histories, $total) {
            $barangay->update(['sms_credits' => $total]);
            SmsTransactionHistory::insert($histories);
        });


        return [
            'status' => 'completed',
            'total' => count($recipients),
            'histories_saved' => count($histories),
            'details' => $responses,
        ];
    }
}
