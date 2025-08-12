<?php

namespace App\Http\Controllers;

use DB;
use App\FileStorage;
use App\PrimeXDrive;
use Illuminate\Http\Request;
use App\Models\BarangayIdentificationTemplate;
use Illuminate\Validation\ValidationException;
use App\Http\Requests\BarangayIdentificationTemplate\StoreRequest;
use App\Http\Requests\BarangayIdentificationTemplate\UpdateRequest;
use App\Http\Resources\BarangayIdentificationTemplate\ListResource;
use App\Http\Repositories\Base\BarangayIdentificationTemplateRepository;

class BarangayIdentificationTemplateController extends Controller
{
    use FileStorage, PrimeXDrive;

    private $barangayIdentificationTemplateRepository;

    public function __construct()
    {
        $this->barangayIdentificationTemplateRepository = new BarangayIdentificationTemplateRepository;
    }

    public function index(Request $request)
    {
        $templates = BarangayIdentificationTemplate::query();

        $templates->when($request->filled('search'), function ($query) use ($request) {
            $query->where('name', 'like', '%' . $request->search . '%');
        });

        return ListResource::collection($templates->paginate(10));
    }

    public function getAvailableTemplates()
    {
        $constituentType = request()->input('constituentType', 1);

        $templates = BarangayIdentificationTemplate::query();

        $templates->when($constituentType, function ($query) use ($constituentType) {
            $query->where('constituent_type_id', $constituentType);
        });

        return ListResource::collection($templates->get());
    }

    public function store(StoreRequest $request)
    {
        DB::beginTransaction();
        try {
            $request->validated();

            $response = $this->barangayIdentificationTemplateRepository->store($request);

            DB::commit();

            return $response;
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'An error occurred while storing the template: ' . $e->getMessage()], 500);
        }
    }

    public function update(UpdateRequest $request, $tenant, $id)
    {
        DB::beginTransaction();
        try {
            $template = BarangayIdentificationTemplate::find($id);

            if (!$template) {
                return response()->json(['message' => 'Template not found'], 404);
            }

            $request->validated();

            $response = $this->barangayIdentificationTemplateRepository->update($template, $request);

            DB::commit();

            return $response;
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'An error occurred while storing the template: ' . $e->getMessage(),
        'line' => $e->getLine(),
    'file' => $e->getFile()], 500);
        }
    }

    public function edit($tenant, $id)
    {
        return $this->barangayIdentificationTemplateRepository->edit($id);
    }

    public function destroy($tenant, $id)
    {
        DB::beginTransaction();
        try {
            $template = BarangayIdentificationTemplate::find($id);

            if (!$template) {
                return response()->json(['message' => 'Template not found'], 404);
            }

            $prerequisiteTemplates = BarangayIdentificationTemplate::limit(3)->get();

            if ($prerequisiteTemplates->contains('id', $id)) {
                return response()->json(['message' => 'Cannot delete a prerequisite template'], 400);
            }

            $this->deletePDriveFile($template->approvals['signature']);
            $this->deletePDriveFile($template->approvals['signature']);

            $template->delete();

            DB::commit();

            return response()->json(['message' => 'Template deleted successfully'], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'An error occurred while deleting the template: ' . $e->getMessage()], 500);
        }
    }

    public function preview($tenant, $id)
    {
        return $this->barangayIdentificationTemplateRepository->preview($id);
    }
}
