<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BarangayDocumentRequests;
use App\Http\Resources\BarangayDocumentRequest\ListResource;
use App\Http\Repositories\Base\BarangayDocumentRequestRepository;

class BarangayDocumentRequestController extends Controller
{
    private $barangayDocumentRequestRepository;

    public function __construct()
    {
        $this->barangayDocumentRequestRepository = new BarangayDocumentRequestRepository();
    }
    public function index(Request $request)
    {
        $filter = $request->query('filterStatus', null);
        $filterConstituent = $request->query('filterConstituent', null);
        $requests = BarangayDocumentRequests::query();

        $requests // <- this should be $requests, not $request
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->whereRaw('LOWER(constituent_data) LIKE ?', ['%' . strtolower($request->search) . '%']);
            })
            ->when($request->filled('startDate') && $request->filled('endDate'), function ($query) use ($request) {
                $query->whereBetween('created_at', [
                    $request->startDate . ' 00:00:00',
                    $request->endDate . ' 23:59:59'
                ]);
            })->when($filterConstituent != null, function ($query) use ($filterConstituent) {
                $query->where('constituent', $filterConstituent);
            })
            ->when($filter != null, function ($query) use ($filter) {
                $query->where('status', $filter);
            });

        return ListResource::collection(
            $requests->latest()->paginate(10)
        );
    }

    public function show($tenant, $id)
    {
        $request = BarangayDocumentRequests::find($id);

        if (!$request) {
            return response()->json(['message' => 'Document request not found'], 404);
        }

        return response()->json($request);
    }

    public function validateRequest(Request $request)
    {
        return $this->barangayDocumentRequestRepository->validateRequest($request);
    }

    public function approveRequest(Request $request)
    {
        return $this->barangayDocumentRequestRepository->approveRequest($request);
    }

    public function rejectRequest(Request $request)
    {
        return $this->barangayDocumentRequestRepository->rejectRequest($request);
    }

    public function completeRequest(Request $request)
    {
        return $this->barangayDocumentRequestRepository->completeRequest($request);
    }
}
