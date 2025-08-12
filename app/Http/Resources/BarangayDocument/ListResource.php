<?php

namespace App\Http\Resources\BarangayDocument;

use App\Models\BarangayDocument;
use Carbon\Carbon;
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
        $documentModel = new BarangayDocument();
        return [
            'id' => $this->id,
            'code' => $this->code,
            'constituent' => $documentModel->constituentTypes[$this->constituent_type_id] ?? null,
            'valid_until' => isset($this->content['expiration_date'])
                ? Carbon::parse($this->content['expiration_date'])->format('F j, Y')
                : null,
            'created_by' => $this->createdBy ? $this->createdBy->profile->fullName() : 'System',
            'created_at' => $this->created_at->diffForHumans(),
        ];
    }
}
