<?php

namespace App\Services;

use App\Models\SmsTransactionHistory;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TxtBoxSmsService
{
    public function send(string $recipient, string $message, string $sender = 'barangay')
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

        $barangayId = tenant('barangay_id') ?? '0000';
        $monthYear = now()->format('mY');

        $existingCount = SmsTransactionHistory::where('name', 'like', "SMSTRNSCT-{$monthYear}{$barangayId}-%")->count();
        $increment = str_pad($existingCount + 1, 3, '0', STR_PAD_LEFT);
        $transactionName = "SMSTRNSCT-{$monthYear}{$barangayId}-{$increment}";
        $status = $response->successful() ? 'Approved' : 'Failed';



        SmsTransactionHistory::create([
            'name' => $transactionName,
            'credit_amount' => round((strlen($message) / 150) * 0.40, 2),
            'status' => $status,
            'initiated_by' => auth()->user()?->username ?? 'System',
            'message' => $message,
        ]);

        if (!$response->successful()) {

            throw new \Exception("Failed to send SMS: " . $response->body());
        }

        return $response->json();
    }
}
