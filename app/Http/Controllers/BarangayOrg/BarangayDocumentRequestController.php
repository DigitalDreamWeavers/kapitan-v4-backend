<?php

namespace App\Http\Controllers\BarangayOrg;

use DB;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\BarangayOrg\BarangayDocumentRequest\StoreRequest;
use App\Http\Repositories\BarangayOrg\BarangayDocumentRequestRepository;

class BarangayDocumentRequestController extends Controller
{
    private $barangayDocumentRequestRepository;

    public function __construct()
    {
        $this->barangayDocumentRequestRepository = new BarangayDocumentRequestRepository();
    }
    public function store(StoreRequest $request)
    {
        DB::beginTransaction();
        try{
            $request->validated();

            $response = $this->barangayDocumentRequestRepository->store($request);

            DB::commit();

            return $response;

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'An error occurred while processing your request.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
