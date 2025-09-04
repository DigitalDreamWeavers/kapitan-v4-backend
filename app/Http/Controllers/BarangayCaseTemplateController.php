<?php

namespace App\Http\Controllers;

use App\Http\Repositories\Base\BarangayCaseTemplateRepository;
use App\Http\Requests\BarangayCaseTemplate\StoreRequest;
use App\Http\Requests\BarangayCaseTemplate\UpdateRequest;
use App\Http\Resources\BarangayCaseTemplate\ListResource;
use App\Models\BarangayCaseTemplate;
use DB;
use Illuminate\Http\Request;

class BarangayCaseTemplateController extends Controller
{
    private $barangayCaseTemplateRepository;

    public function __construct()
    {
        $this->barangayCaseTemplateRepository = new BarangayCaseTemplateRepository();
    }

    public function index(Request $request)
    {
        $templates = BarangayCaseTemplate::query();

        $templates->when(
            $request->filled('search'),
            function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%');
            }
        );

        return ListResource::collection($templates->paginate(10));
    }

    public function store(StoreRequest $request)
    {
        DB::beginTransaction();
        try {
            $request->validated();

            $response = $this->barangayCaseTemplateRepository->store($request);

            DB::commit();

            return $response;
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'An error occurred while creating the template. ' . $e->getMessage()], 500);
        }
    }

    public function update(UpdateRequest $request, $tenant, $id)
    {
        DB::beginTransaction();
        try {
            $template = BarangayCaseTemplate::find($id);

            if (!$template) {
                return response()->json(['message' => 'Template not found'], 404);
            }

            $request->validated();

            $response = $this->barangayCaseTemplateRepository->update($template, $request);

            DB::commit();

            return $response;
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'An error occurred while updating the template.' . $e->getMessage()], 500);
        }
    }

    public function destroy($tenant, $id)
    {
        DB::beginTransaction();
        try {
            $template = BarangayCaseTemplate::find($id);

            if (!$template) {
                return response()->json(['message' => 'Template not found'], 404);
            }

            $template->delete();

            DB::commit();

            return response()->json(['message' => 'Template deleted successfully'], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'An error occurred while deleting the template.'], 500);
        }

    }

    public function show($tenant, $id)
    {
        return $this->barangayCaseTemplateRepository->show($id);
    }

    public function getTemplates()
    {
        $templates = tenant()->caseTemplates()->get();

        return response()->json($templates->map(function ($template) {
            return [
                'id' => $template->id,
                'name' => $template->name,
            ];
        }));
    }
}
