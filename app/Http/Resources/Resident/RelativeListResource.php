<?php

namespace App\Http\Resources\Resident;

use App\Models\ResidentInformation;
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
        $residentInformationModel = new ResidentInformation();
        return [
            'id' => $this->relative->id,
            'full_name' => $this->relative->fullName(),
            'civil_status' => $this->relative->information->civil_status ? $residentInformationModel->civilStatuses[$this->relative->information->civil_status] : 'N/A',
            'relationship' => $this->relationship,
            'age' => $this->relative->age(),
            'created_at' => $this->created_at->diffForHumans(),
        ];
    }
}
