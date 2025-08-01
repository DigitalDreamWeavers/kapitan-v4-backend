<?php

namespace App\Http\Resources\BarangayBlotter;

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
        $columns = collect($request->input('columns', [
            "Filed Date",
            "Complainant",
            "Respondent",
            "Incident Type",
            "Incident Place",
            "Incident Date",
            "Incident Time"
        ]));

        $arr = [
            'id' => $this->id,
        ];

        if ($columns->contains('Filed Date')) {
            $arr['case_filed_date'] = $this->case_filed_date;
        }

        if ($columns->contains('Complainant')) {
            $arr['complainant'] = $this->complainant_type == 1 ? $this->complainantFullName('LN, F. M') : $this->complainant_group_name;
        }

        if ($columns->contains('Respondent')) {
            $arr['respondent'] = $this->respondent_type == 1 ? $this->respondentFullName('LN, F. M') : $this->respondent_group_name;
        }

        if ($columns->contains('Incident Type')) {
            $arr['incident_type'] = $this->incident_type ?? '';
        }

        if ($columns->contains('Incident Place')) {
            $arr['incident_place'] = $this->incident_place ?? '';
        }

        if ($columns->contains('Incident Date')) {
            $arr['incident_date'] = $this->incident_date ?? '';
        }

        if ($columns->contains('Incident Time')) {
            $arr['incident_time'] = $this->incident_time ?? '';
        }

        return $arr;
    }
}
