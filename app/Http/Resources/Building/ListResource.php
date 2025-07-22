<?php

namespace App\Http\Resources\Building;

use App\Models\Building;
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
        $buildingModel = new Building();
        return [
            'id' => $this->id,
            'code' => $this->code,
            'owner_name' => $this->owner_name,
            'photo' => $this->owner_photo ? getDOAsset($this->owner_photo) : null,
            'classification' => $buildingModel->classifications[$this->classification] ?? 'N/A',
            'address' => $this->address,
            'date_registered' => $this->created_at ? $this->created_at->format('F, d Y') : null,
            'barangay' => $this->barangay ? $this->barangay->name : null,
            'lates_transaction' => $this->latestTransaction() ? $this->latestTransaction()->created_at->diffForHumans() : 'N/A',
        ];
    }
}
