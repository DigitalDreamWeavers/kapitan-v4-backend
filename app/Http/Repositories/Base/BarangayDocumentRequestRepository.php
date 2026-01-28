<?php

namespace App\Http\Repositories\Base;

use App\Models\Building;
use App\Models\Resident;
use App\Models\Establishment;
use App\Services\TxtBoxSmsService;
use App\Models\BarangayDocumentRequests;

class BarangayDocumentRequestRepository
{
    private $txtBoxSmsService;

    public function __construct()
    {
        $this->txtBoxSmsService = new TxtBoxSmsService();
    }

    public function validateRequest($request)
    {
        $docRequest = BarangayDocumentRequests::find($request['id']);

        if (!$docRequest) {
            return response()->json(['message' => 'Document request not found.'], 404);
        }

        $data = $docRequest->constituent_data;
        $constituent = null;

        if ($docRequest->constituent == 1) {
            $constituent = Resident::where('first_name', $data['first_name'] ?? null)
                ->where('middle_name', $data['middle_name'] ?? null)
                ->where('last_name', $data['last_name'] ?? null)
                ->whereDate('date_of_birth', $data['date_of_birth'] ?? null)
                ->where('barangay_id', tenant('barangay_id'))
                ->first();

            if (!$constituent) {
                return response()->json([
                    'message' => 'We could not find a matching resident in our system. Validation cannot proceed without a valid record.'
                ], 404);
            }

        } elseif ($docRequest->constituent == 2) {
            $constituent = Establishment::where('name', $data['name'] ?? null)
                ->where('type', $data['type'] ?? null)
                ->where('owner_name', $data['owner_name'] ?? null)
                ->where('barangay_id', tenant('barangay_id'))
                ->first();

            if (!$constituent) {
                return response()->json([
                    'message' => 'We could not find a matching establishment record in our system. Validation cannot proceed without a valid record.'
                ], 404);
            }

        } elseif ($docRequest->constituent == 3) {
            $constituent = Building::where('size', $data['size'] ?? null)
                ->where('owner_name', $data['owner_name'] ?? null)
                ->where('owner_contact_no', $data['owner_contact_no'] ?? null)
                ->where('barangay_id', tenant('barangay_id'))
                ->first();

            if (!$constituent) {
                return response()->json([
                    'message' => 'We could not find a matching building record in our system. Validation cannot proceed without a valid record.'
                ], 404);
            }
        }

        return response()->json([
            'message' => 'Request validated successfully.',
            'constituent' => [
                'id' => $constituent->id,
                ...$data,
                'request' => [
                    'id' => $docRequest->id,
                    'template' => $docRequest->template_id,
                    'inputs' => $docRequest->document_data,
                    'path' => $docRequest->path ? getDOAsset($docRequest->path) : null,
                ]
            ],
        ]);
    }

    public function approveRequest($request)
    {
        $docRequest = BarangayDocumentRequests::find($request['id']);

        if (!$docRequest) {
            return response()->json(['message' => 'Document request not found.'], 404);
        }

        $docRequest->update([
            'status' => 1,
        ]);

        $this->txtBoxSmsService->send(
            $docRequest->constituent_data['contact_no'] ?? $docRequest->constituent_data['owner_contact_no'],
            'Your document request has been approved. You can now proceed to claim your document.',
            'primex',
            'barangay'
        );

        return response()->json([
            'message' => 'Document request approved successfully.',
            'request' => $docRequest
        ]);
    }

    public function rejectRequest($request)
    {
        $docRequest = BarangayDocumentRequests::find($request['id']);
        if (!$docRequest) {
            return response()->json(['message' => 'Document request not found.'], 404);
        }

        $docRequest->update([
            'status' => 2,
        ]);

        $reason = $request->reason ?? 'I regret to inform you that your document request has been rejected. Please contact the barangay office for further assistance.';

        $this->txtBoxSmsService->send(
            $docRequest->constituent_data['contact_no'] ?? $docRequest->constituent_data['owner_contact_no'],
            $reason,
            'primex',
            'barangay'
        );

        return response()->json([
            'message' => 'Document request rejected successfully.',
            'request' => $docRequest
        ]);
    }

    public function completeRequest($request)
    {
        $docRequest = BarangayDocumentRequests::find($request['id']);
        if (!$docRequest) {
            return response()->json(['message' => 'Document request not found.'], 404);
        }

        $docRequest->update([
            'status' => 3,
            'path' => $request['path'] ? $request['path'] : null
        ]);

        // $docRequest->delete();

        // $this->txtBoxSmsService->send(
        //     $docRequest->constituent_data['contact_no'] ?? $docRequest->constituent_data['owner_contact_no'],
        //     'I regret to inform you that your document request has been rejected. Please contact the barangay office for further assistance.',
        //     'primex',
        //     'barangay'
        // );

        return response()->json([
            'message' => 'Document request rejected successfully.',
            'request' => $docRequest
        ]);

    }
}
