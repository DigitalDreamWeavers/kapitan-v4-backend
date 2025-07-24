<?php

namespace App\Http\Repositories\BarangayOrg;

use App\Models\BarangayDocumentRequests;
use App\Services\TxtBoxSmsService;

class BarangayDocumentRequestRepository
{
    private $txtBoxSmsService;

    public function __construct()
    {
        $this->txtBoxSmsService = new TxtBoxSmsService();
    }

    public function store($request)
    {
        $newRequest = BarangayDocumentRequests::create([
            'barangay_profile_id' => tenant('id'),
            'constituent' => $request['constituent'],
            'constituent_data' => $request['constituent_data'],
            'document_data' => $request['document_data'],
            'template_id' => $request['template_id'],
            'status' => 0,
        ]);

        $constituentData = $newRequest->constituent_data;

        $this->txtBoxSmsService->send(
            $constituentData['contact_no'] ?? $constituentData['owner_contact_no'],
            'Your document request has been received. We will notify you once it is processed.',
            'primex',
            'barangay'
        );

        return response()->json([
            'message' => 'Document request created successfully.',
            'data' => $newRequest,
        ], 201);
    }
}
