<?php

namespace App\Http\Resources\Establishment;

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
            'code' => $this->code,
            'owner_name' => $this->owner_name,
            'establishment_name' => $this->name,
            'type' => $this->type,
            'created_at' => $this->created_at,
            'address' => $this->address,
            'latest_transaction' => $this->latestTransaction() ? $this->latestTransaction()->created_at->diffForHumans() : 'N/A',
        ];
    }
}
