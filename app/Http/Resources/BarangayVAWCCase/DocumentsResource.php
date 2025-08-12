<?php

namespace App\Http\Resources\BarangayVAWCCase;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DocumentsResource extends JsonResource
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
            'title' => $this->case->title(),
            'case_level' => $this->case_level,
            'name' => $this->name,
            'created_by' => $this->createdBy ? $this->createdBy->profile->fullName() : 'System',
            'created_at' => $this->created_at->diffForHumans(),
        ];
    }
}
