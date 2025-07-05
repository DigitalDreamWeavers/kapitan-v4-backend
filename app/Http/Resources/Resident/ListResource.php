<?php

namespace App\Http\Resources\Resident;

use App\Models\ResidentInformation;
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
        $residentInformationModel = new ResidentInformation();

        return [
            'id' => $this->id,
            'code' => $this->code,
            'full_name' => $this->fullName(),
            'photo' => $this->photo ? asset('storage/' . $this->photo) : null,
            'age' => $this->age(),
            'gender' => $this->gender,
            'address' => $this->address,
            'civil_status' => $this->information->civil_status ? $residentInformationModel->civilStatuses[$this->information->civil_status] : 'N/A',
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
