<?php

namespace App\Http\Resources\SMS;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SmsTransactionHistoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'credit_amount' => $this->credit_amount,
            'status' => $this->status,
            'initiated_by' => $this->initiated_by,
            'message' => $this->message
        ];
    }
}
