<?php

namespace App\Services;

use Exception;

class AiService
{
    public function send($userMessage)
    {
        $costs = parseData(tenant()->systemSetting->ai_settings)['costs'];
        $currentCredits = tenant()->ai_credits;
        
        if((int) $currentCredits < (int) $costs) {
            throw new Exception('Error Insufficient Credits');
        }

        tenant()->update([
            'ai_credits' => $currentCredits - $costs
        ]);

        tenant()->aiTransactions()->create([
            'amount' => $costs,
            'message' => $userMessage,
            'created_by' => auth()->id()
        ]);
    }
}
