<?php

namespace App\Http\Resources\Resident;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AssistanceListResource extends JsonResource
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
            "date_received" => $this->date_received,
            "description" => $this->description,
            "remarks" => $this->remarks,
            "photo" => getDOAsset($this->photo),
        ];
    }
}
