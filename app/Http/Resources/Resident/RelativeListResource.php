<?php

namespace App\Http\Resources\Resident;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RelativeListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->relative->id,
            'full_name' => $this->relative->fullName(),
            'relationship' => $this->relationship,
            'age' => $this->relative->age(),
            'created_at' => $this->created_at->diffForHumans(),
        ];
    }
}
