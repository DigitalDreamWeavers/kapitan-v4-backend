<?php

namespace App\Http\Resources\Document;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class DocumentReportResource extends JsonResource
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
            'category' => $this->cagetogory,
            'code' => $this->code,
            'actor' => $this->actor,
            'link' => $this->link ? Storage::disk('spaces')->url($this->link) : null,
            'created_at' => Carbon::parse($this->created_at)->format('m-d-Y')
        ];
    }
}
