<?php

namespace App\Http\Resources\BarangayBlotter;

use Illuminate\Http\Request;
use App\Models\BarangayBlotter;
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
        $barangayBlotterModel = new BarangayBlotter();
        return [
            'id' => $this->id,
            'blotter_title' => $this->title(),
            'blotter_no' => $this->blotter_no,
            'blotter_date' => $this->blotter_date,
            'incident_type' => $this->incident_type,
            // 'blotter_status' => $this->blotter_status ? $barangayBlotterModel->blotterStatuses[$this->blotter_status] : null,
            'approved' => $this->is_approved,
            'created_at' => $this->created_at->diffForHumans(),
            'updated_at' => $this->updated_at ? $this->updated_at->diffForHumans() : null,
        ];
    }
}
