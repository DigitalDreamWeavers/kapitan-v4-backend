<?php

namespace App\Http\Controllers\BarangayOrg;

use App\Http\Repositories\BarangayOrg\BarangayBlotterRepository;
use App\Http\Requests\BarangayOrg\BarangayBlotter\StoreRequest;
use DB;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class BarangayBlotterController extends Controller
{
    private $barangayBlotterRequestRepository;

    public function __construct()
    {
        $this->barangayBlotterRequestRepository = new BarangayBlotterRepository();
    }

    public function store(StoreRequest $request)
    {
        DB::beginTransaction();
        try {
            $request->validated();

            $response = $this->barangayBlotterRequestRepository->store($request);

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
