<?php

namespace App\Http\Resources\Resident;

use App\Models\Resident;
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
        $residentModel = new Resident();
        return [
            'id' => $this->id,
            'code' => $this->code,
            'full_name' => $this->fullName(),
            'photo' => $this->photo ? getDOAsset($this->photo) : null,
            'age' => $this->age(),
            'gender' => $residentModel->genders[$this->gender],
            'address' => $this->address,
            'civil_status' => $this->information->civil_status ? $residentInformationModel->civilStatuses[$this->information->civil_status] : 'N/A',
            'lupon_cases' => $this->luponCases()->count(),
            'outside_records' => $this->outsideRecords()->count(),
            'created_at' => $this->created_at ? $this->created_at->diffForHumans() : 'N/A',
            'is_voter' => $this->is_voter,
            'latest_transaction' => $this->latestTransaction() ? $this->latestTransaction()->created_at->diffForHumans() : 'N/A',
        ];
    }
}
