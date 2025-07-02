<?php

namespace App\Http\Resources\Resident;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DashboardResource extends JsonResource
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
            'full_name' => $this->fullName(),
            'photo' => $this->photo ? asset('storage/' . $this->photo) : null,
            'age' => $this->age(),
            'created_at' => $this->created_at->diffForHumans(),
            'created_by' => $this->createdBy ? [
                'id' => $this->createdBy->id,
                'full_name' => $this->createdBy->profile->fullName(),
            ] : null,
        ];
    }
}
