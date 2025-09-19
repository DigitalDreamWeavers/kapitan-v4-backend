<?php

namespace App\Http\Resources\Resident;

use App\Models\BarangayTemplate;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\BarangayDocument;
use Illuminate\Http\Resources\Json\JsonResource;

class GeneratedDocsResource extends JsonResource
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
            'code' => $this->code,
            'constituent' => $this->constituent ? $this->constituent->fullName() : 'Not Found',
            'valid_until' => isset($this->content['expiration_date'])
                ? Carbon::parse($this->content['expiration_date'])->format('F j, Y')
                : null,
            'type' => optional(BarangayTemplate::find($this->template_id))->name,
            'created_by' => $this->createdBy ? $this->createdBy->profile->fullName() : 'System',
            'created_at' => $this->created_at->diffForHumans(),
        ];
    }
}
