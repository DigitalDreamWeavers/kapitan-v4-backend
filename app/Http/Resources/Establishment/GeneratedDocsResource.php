<?php

namespace App\Http\Resources\Establishment;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GeneratedDocsResource extends JsonResource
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
            'name' => $this->constituent->name,
            'owner' => $this->constituent->owner_name,
            'created_by' => $this->createdBy->profile->fullName(),
            'created_at' => $this->created_at->diffForHumans(),
        ];
    }
}
