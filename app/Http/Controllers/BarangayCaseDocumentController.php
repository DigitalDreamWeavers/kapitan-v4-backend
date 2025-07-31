<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\BarangayCaseDocument;
use App\Http\Requests\BarangayCaseDocument\StoreRequest;
use App\Http\Resources\BarangayCaseDocument\ListResource;
use App\Http\Repositories\Base\BarangayCaseDocumentRepository;

class BarangayCaseDocumentController extends Controller
{
    private $barangayCaseDocumentRepository;

    public function __construct()
    {
        $this->barangayCaseDocumentRepository = new BarangayCaseDocumentRepository();
    }

    public function index(Request $request)
    {
        $filterCase = $request->input('natureOfCase');

        $documents = BarangayCaseDocument::query();

        // Apply filter if provided
        if ($filterCase === 'VAWC') {
            // Only get documents where the related case has nature_of_case = 'VAWC'
            $documents->whereHas('case', function ($query) {
                $query->where('nature_of_case', 'VAWC');
            });
        } elseif ($filterCase === 'case') {
            // Get all documents where nature_of_case is NOT VAWC
            $documents->whereHas('case', function ($query) {
                $query->where('nature_of_case', '!=', 'VAWC');
            });
        }

        return ListResource::collection($documents->orderBy('created_at', 'desc')->paginate(10));
    }

    public function store(StoreRequest $request)
    {
        DB::beginTransaction();
        try {
            $request->validated();

            $response = $this->barangayCaseDocumentRepository->store($request);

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
        return $this->barangayCaseDocumentRepository->download($id);
    }
}
