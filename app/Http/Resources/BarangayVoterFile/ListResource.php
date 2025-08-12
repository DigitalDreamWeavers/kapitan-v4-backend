<?php

namespace App\Http\Resources\BarangayVoterFile;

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
            'file_name' => $this->file_name,
            'file_path' => $this->file_path,
            'status' => $this->statuses[$this->status] ?? 'Unknown',
            'created_by' => $this->createdBy ? $this->createdBy->profile->fullName() : 'System',
            'created_at' => $this->created_at->diffForHumans(),
        ];
    }
}
