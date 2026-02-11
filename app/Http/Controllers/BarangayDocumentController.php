<?php

namespace App\Http\Controllers;

use App\Http\Resources\BarangayDocument\ReportResource;
use DB;
use Illuminate\Http\Request;
use App\Models\BarangayDocument;
use App\Models\BarangayTemplate;
use App\Http\Requests\BarangayDocument\StoreRequest;
use App\Http\Resources\BarangayDocument\ListResource;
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
            $contentPayload = $request->input('content');
            $optionsPayload = $request->input('options');
            \Log::info(
                'DOC payload content',
                is_string($contentPayload) ? (json_decode($contentPayload, true) ?? []) : ($contentPayload ?? [])
            );
            \Log::info(
                'DOC payload options',
                is_string($optionsPayload) ? (json_decode($optionsPayload, true) ?? []) : ($optionsPayload ?? [])
            );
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

    public function nextCode(Request $request)
    {
        $request->validate([
            'template_id' => ['required', 'integer', 'exists:barangay_templates,id'],
        ]);

        $template = BarangayTemplate::findOrFail($request->template_id);
        $code = $this->barangayDocumentRepository->generateCode($template);

        return response()->json([
            'code' => $code,
        ]);
    }

    public function download($tenant, $id)
    {
        return $this->barangayDocumentRepository->download($id);
    }

    public function report(Request $request)
    {
        $query = BarangayTemplate::with([
            'documents' => function ($q) use ($request) {
                if (!blank($request->date_from) && !blank($request->date_to)) {
                    $q->whereBetween('created_at', [
                        $request->date_from . ' 00:00:00',
                        $request->date_to . ' 23:59:59'
                    ]);
                }
            }
        ]);

        return ReportResource::collection($query->paginate(10));
    }
}
