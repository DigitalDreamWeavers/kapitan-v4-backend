<?php

namespace App\Http\Controllers;

use App\Http\Requests\BarangayTemplate\UpdateRequest;
use App\Http\Resources\BarangayDocumentTemplate\ListResource;
use App\Models\BarangayTemplate;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\BarangayTemplate\StoreRequest;
use App\Http\Repositories\Base\BarangayDocumentTemplateRepository;

class BarangayDocumentTemplateController extends Controller
{
    private $barangayDocumentTemplateRepository;

    public function __construct()
    {
        $this->barangayDocumentTemplateRepository = new BarangayDocumentTemplateRepository();
    }

    public function index(Request $request)
    {
        $template = BarangayTemplate::query();

        $template->when($request->filled('search'), function ($query) use ($request) {
            $query->where('name', 'like', '%' . $request->search . '%');
        });

        return ListResource::collection($template->paginate(10));
    }

    public function store(StoreRequest $request)
    {
        DB::beginTransaction();
        try {

            $request->validated();

            $response = $this->barangayDocumentTemplateRepository->store($request);

            DB::commit();

            return $response;
        } catch (Exception $e) {
            return response()->json([
                'message' => 'An error occurred while processing your request.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update(UpdateRequest $request, $tenant, $id)
    {
        DB::beginTransaction();
        try {

            $template = BarangayTemplate::find($id);

            if (!$template) {
                return response()->json([
                    'message' => 'Barangay template not found.'
                ], 404);
            }
            $request->validated();

            $response = $this->barangayDocumentTemplateRepository->update($template, $request);

            DB::commit();

            return $response;
        } catch (Exception $e) {
            return response()->json([
                'message' => 'An error occurred while processing your request.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show($tenant, $id)
    {
        return $this->barangayDocumentTemplateRepository->show($id);
    }

    public function destroy($tenant, $id)
    {
        DB::beginTransaction();
        try {
            $template = BarangayTemplate::find($id);

            $template->delete();

            DB::commit();

            return response()->json([
                'message' => 'Barangay template deleted successfully.'
            ]);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'An error occurred while processing your request.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getTemplatesByConstituentType(Request $request)
    {
        $templates = BarangayTemplate::query()
            ->when($request->filled('constituent_type_id'), function ($query) use ($request) {
                $query->where('constituent_type_id', $request->constituent_type_id);
            })
            ->get(); // ← assign the result

        return response()->json($templates->map(function ($template) {
            return [
                'id' => $template->id,
                'name' => $template->name,
            ];
        }));
    }

}
