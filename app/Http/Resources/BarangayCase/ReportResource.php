<?php

namespace App\Http\Resources\BarangayCase;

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
            'Filed Date',
            'Complainant',
            'Respondent',
            'Case Level',
            'Nature Of Case',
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

        if ($columns->contains('Case Level')) {
            $arr['case_level'] = $this->case_level ?? '';
        }

        if ($columns->contains('Nature Of Case')) {
            $arr['nature_of_case'] = $this->nature_of_case ?? 'N/A';
        }

        return $arr;
    }
}
