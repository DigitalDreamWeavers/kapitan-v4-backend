<?php

namespace App\Http\Resources\BarangayPersonnel;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class IdentificationListResource extends JsonResource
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
            'created_by' => $this->createdBy ? $this->createdBy->profile->fullName() : 'System',
            'created_at' => $this->created_at->diffForHumans(),
            'constituent' => $this->constituent ? $this->constituent->name : 'Not Found',
        ];
    }
}
