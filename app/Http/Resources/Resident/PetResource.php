<?php

namespace App\Http\Resources\Resident;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class PetResource extends JsonResource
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
            'fullName' => $this->full_name,
            'photo' => $this->photo ? Storage::disk('spaces')->url($this->photo) : null,
            'dateOfBirth' => $this->date_of_birth,
            'sex' => $this->gender,
            'petType' => $this->type,
            'residentId' => $this->resident->id
        ];
    }
}
