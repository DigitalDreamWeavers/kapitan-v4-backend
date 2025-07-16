<?php

namespace App\Http\Resources\BarangayDocument;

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
        return [
            'id' => $this->id,
            'code' => $this->code,
            'valid_until' => $this->content && isset($this->content['expiration_date'])
                ? Carbon::parse($this->content['expiration_date'])->format('F j, Y')
                : null,
            'created_by' => $this->createdBy->profile->fullName(),
            'created_at' => $this->created_at->diffForHumans(),
        ];
    }
}
