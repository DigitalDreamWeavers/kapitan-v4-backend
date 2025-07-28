<?php

namespace App\Http\Resources\Resident;

use App\Models\Resident;
use App\Models\ResidentInformation;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReportResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $residentModel = new Resident();
        $residentInformationModel = new ResidentInformation();

        $columns = collect($request->input('columns', [
            'Date Registered',
            'Full Name',
            'Gender',
            'Civil Status',
            'Purok',
            'Street',
            'Head of Household',
        ]));

        $arr = [
            'id' => $this->id,
        ];

        if ($columns->contains('Date Registered')) {
            $arr['date_registered'] = $this->created_at->format('Y-m-d');
        }

        if ($columns->contains('Full Name')) {
            $arr['full_name'] = $this->fullName();
        }

        if ($columns->contains('Gender')) {
            $arr['gender'] = $this->gender ? $residentModel->genders[$this->gender] : 'N/A';
        }

        if ($columns->contains('Civil Status')) {
            $arr['civil_status'] = $this->information->civil_status ? $residentInformationModel->civilStatuses[$this->information->civil_status] : 'N/A';
        }

        if ($columns->contains('Purok')) {
            $arr['purok'] = $this->purok ? $this->purok->name : 'N/A';
        }

        if ($columns->contains('Street')) {
            $arr['street'] = $this->street ? $this->street->name : 'N/A';
        }

        if ($columns->contains('Head of Household')) {
            $arr['head_of_household'] = $this->information->is_household ? 'Yes' : 'No';
        }

        return $arr;
    }
}
