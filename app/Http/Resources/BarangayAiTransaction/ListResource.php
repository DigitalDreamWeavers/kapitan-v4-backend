<?php

namespace App\Http\Resources\BarangayAiTransaction;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ListResource extends JsonResource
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
            'message' => $this->message,
            'amount' => $this->amount,
            'created_by' => $this->created_by ? $this->createdBy ? "{$this->createdBy->profile->fullName()} ({$this->createdBy->username})" : 'N/A' : 'N/A'
        ];
    }
}
