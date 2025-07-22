<?php

namespace App\Http\Resources\Resident;

use App\Models\Pet;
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
        $petModel = new Pet();
        return [
            'id' => $this->id,
            'name' => $this->name,
            'photo' => $this->photo ? getDOAsset($this->photo) : null,
            'date_of_birth' => $this->date_of_birth,
            'age' => $this->age(),
            'sex' => $this->gender ? [
                'id' => $this->gender,
                'name' => $petModel->genders[$this->gender]
            ] : 'N/A',
            'type' => $this->type ? [
                'id' => $this->type,
                'name' => $petModel->types[$this->type]
            ] : 'N/A',
            'resident_id' => $this->resident->id
        ];
    }
}
