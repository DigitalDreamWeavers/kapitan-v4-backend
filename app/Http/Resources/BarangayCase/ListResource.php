<?php

namespace App\Http\Resources\BarangayCase;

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
        return [
            'id' => $this->id,
            'case_filed_date' => $this->case_filed_date,
            'case_level' => $this->case_level,
            'nature_of_case' => $this->nature_of_case,
            'case_type' => $this->case_type,
            'case_status' => $this->case_status,
            'case_no' => $this->case_no,
            'complainant' => [
                'type' => $this->complainant_type,
                'name' => $this->complainant_type == 1 ? $this->complainantFullName() : $this->complainant_group_name,
                'address' => $this->complainant_address,
                'mobile_no' => $this->complainant_mobile_no,
            ],
            'respondent' => [
                'type' => $this->respondent_type,
                'name' => $this->respondent_type == 1 ? $this->respondentFullName() : $this->respondent_group_name,
                'address' => $this->respondent_address,
                'mobile_no' => $this->respondent_mobile_no,
            ],
            'created_at' => $this->created_at->diffForHumans(),
            'updated_at' => $this->updated_at ? $this->updated_at->diffForHumans() : null,
        ];
    }
}
