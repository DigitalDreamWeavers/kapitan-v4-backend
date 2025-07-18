<?php

namespace App\Http\Controllers;

use App\Http\Requests\BarangayIdentificationTemplate\StoreRequest;
use App\Http\Requests\BarangayIdentificationTemplate\UpdateRequest;
use App\Models\BarangayIdentificationTempate;
use DB;
use Illuminate\Http\Request;
use App\Http\Repositories\Base\BarangayIdentificationTemplateRepository;

class BarangayIdentificationTemplateController extends Controller
{
    private $barangayIdentificationTemplateRepository;

    public function __construct()
    {
        $this->barangayIdentificationTemplateRepository = new BarangayIdentificationTemplateRepository;
    }

    public function index(Request $request)
    {
        return null;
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
            $template = BarangayIdentificationTempate::find($id);

            if (!$template) {
                return response()->json(['message' => 'Template not found'], 404);
            }

            $request->validated();

            $response = $this->barangayIdentificationTemplateRepository->update($template, $request);

            DB::commit();

            return $response;
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'An error occurred while storing the template: ' . $e->getMessage()], 500);
        }
    }
}
