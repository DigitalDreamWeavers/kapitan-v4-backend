<?php

namespace App\Http\Resources\Notification;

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
            'title' => $this->title,
            'message' => $this->message,
            'path' => $this->path,
            'read_at' => $this->read_at ? $this->read_at->diffForHumans() : null,
            'sent_at' => $this->sent_at ? $this->sent_at->diffForHumans() : null,
        ];
    }
}
