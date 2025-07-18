<?php

namespace App\Http\Controllers;

use App\Http\Resources\BarangayDocument\ListResource;
use App\Models\BarangayDocument;
use DB;
use Illuminate\Http\Request;
use App\Http\Requests\BarangayDocument\StoreRequest;
use App\Http\Repositories\Base\BarangayDocumentRepository;

class BarangayDocumentController extends Controller
{
    private $barangayDocumentRepository;

    public function __construct()
    {
        $this->barangayDocumentRepository = new BarangayDocumentRepository();
    }

    public function index(Request $request)
    {
        $documents = BarangayDocument::query();

        return ListResource::collection($documents->paginate(10));
    }

    public function store(StoreRequest $request)
    {
        DB::beginTransaction();
        try {
            $request->validated();

            $response = $this->barangayDocumentRepository->store($request);

            DB::commit();

            return $response;
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'An error occurred while processing your request.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function download($tenant, $id)
    {
        return $this->barangayDocumentRepository->download($id);
    }
}
