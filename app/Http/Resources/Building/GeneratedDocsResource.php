<?php

namespace App\Http\Resources\Building;

use App\Models\Building;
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
        $buildingModel = new Building(); // Assuming you have a Building model
        return [
            'id' => $this->id,
            'owner' => $this->constituent->owner_name,
            'size' => $this->constituent->size,
            'classification' => $buildingModel->classifications[$this->constituent->classification],
            'created_by' => $this->createdBy->profile->fullName(),
            'created_at' => $this->created_at->diffForHumans(),
        ];
    }
}
