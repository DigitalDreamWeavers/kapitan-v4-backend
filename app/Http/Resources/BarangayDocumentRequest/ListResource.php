<?php

namespace App\Http\Resources\BarangayDocumentRequest;

use App\Models\BarangayDocumentRequests;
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
        $barangayDocumentRequestModel = new BarangayDocumentRequests();

        return [
            'id' => $this->id,
            'requestor' => $this->constituent == 1
                ? "{$this->constituent_data['last_name']}, {$this->constituent_data['first_name']} {$this->constituent_data['middle_name']}" : $this->constituent_data['owner_name'],
            'template' => $this->template->name ?? 'N/A',
            'status' => $barangayDocumentRequestModel->statusTypes[$this->status],
            'requested_at' => $this->created_at->diffForHumans(),
            'created_at' => $this->created_at,
        ];
    }
}
