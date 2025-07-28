<?php

namespace App\Http\Resources\Resident;

use App\Models\Resident;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ArchiveListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $residentModel = new Resident();
        return [
            'id' => $this->id,
            'code' => $this->code,
            'full_name' => $this->fullName(),
            'photo' => $this->photo ? getDOAsset($this->photo) : null,
            'age' => $this->age(),
            'gender' => $residentModel->genders[$this->gender],
            'address' => $this->address,
            'lupon_cases' => $this->luponCases()->count(),
            'outside_records' => $this->outsideRecords()->count(),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'is_voter' => $this->is_voter,
            'latest_transaction' => $this->latestTransaction() ? $this->latestTransaction()->created_at->diffForHumans() : 'N/A',
        ];
    }
}
