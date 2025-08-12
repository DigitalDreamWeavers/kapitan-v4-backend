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
            'owner' => $this->constituent ? $this->constituent->owner_name : 'Not Found',
            'size' => $this->constituent ? $this->constituent->size : 'Not Found',
            'classification' => $this->constituent ? $buildingModel->classifications[$this->constituent->classification] : 'Not Found',
            'created_by' => $this->createdBy ? $this->createdBy->profile->fullName() : 'System',
            'created_at' => $this->created_at->diffForHumans(),
        ];
    }
}
