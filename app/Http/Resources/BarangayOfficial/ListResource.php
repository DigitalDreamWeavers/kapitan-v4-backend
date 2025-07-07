<?php

namespace App\Http\Resources\BarangayOfficial;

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
            'name' => $this->name,
            'position' => $this->position->name ?? null,
            'term' => $this->start_term . ' - ' . $this->end_term,
            'photo' => $this->photo ? asset('storage/' . $this->photo) : null,
        ];
    }
}
