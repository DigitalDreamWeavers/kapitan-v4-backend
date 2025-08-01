<?php

namespace App\Http\Resources\Establishment;

use App\Models\Establishment;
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
            'Date Registered',
            'Owner Name',
            'Establishment Name',
            'Purok',
            'Street',
            'Type',
        ]));

        $arr = [
            'id' => $this->id,
        ];

        if ($columns->contains('Date Registered')) {
            $arr['date_registered'] = $this->created_at->format('Y-m-d');
        }

        if ($columns->contains('Owner Name')) {
            $arr['owner_name'] = $this->owner_name;
        }

        if ($columns->contains('Establishment Name')) {
            $arr['name'] = $this->name ?? '';
        }

        if ($columns->contains('Purok')) {
            $arr['purok'] = $this->purok ? $this->purok->name : 'N/A';
        }

        if ($columns->contains('Street')) {
            $arr['street'] = $this->street ? $this->street->name : 'N/A';
        }

        if ($columns->contains('Type')) {
            $arr['type'] = $this->type ?? '';
        }

        return $arr;
    }
}
