<?php

namespace App\Http\Resources\BarangayCase;

use App\Models\BarangayCase;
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
        $barangayCaseModel = new BarangayCase();

        return [
            'id' => $this->id,
            'case_title' => sprintf(
                '%s vs %s',
                $this->complainant_type == 1
                ? $this->complainantFullName()
                : $this->complainant_group_name,
                $this->respondent_type == 1
                ? $this->respondentFullName()
                : $this->respondent_group_name
            ),
            'case_filed_date' => $this->case_filed_date,
            'case_level' => $this->case_level,
            'nature_of_case' => $this->nature_of_case,
            'case_type' => $this->case_type,
            'case_status' => $this->case_status ? $barangayCaseModel->caseStatuses[$this->case_status] : null,
            'case_no' => $this->case_no,
            'created_at' => $this->created_at->diffForHumans(),
            'updated_at' => $this->updated_at ? $this->updated_at->diffForHumans() : null,
        ];
    }
}
