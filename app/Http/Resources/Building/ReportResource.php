<?php

namespace App\Http\Resources\Building;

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
            'Classification',
            'Size',
            'Purok',
            'Street',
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

        if ($columns->contains('Classification')) {
            $arr['classification'] = $this->classification ? $this->classifications[$this->classification] : '';
        }

        if ($columns->contains('Size')) {
            $arr['size'] = $this->size ?? '';
        }

        if ($columns->contains('Purok')) {
            $arr['purok'] = $this->purok ? $this->purok->name : 'N/A';
        }

        if ($columns->contains('Street')) {
            $arr['street'] = $this->street ? $this->street->name : 'N/A';
        }

        return $arr;
    }
}
