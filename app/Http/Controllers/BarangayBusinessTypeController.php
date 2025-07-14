<?php

namespace App\Http\Controllers;

use App\Http\Resources\BusinessType\ListResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\BarangayBusinessType;
use App\Rules\BarangayBusinessType\UniqueName;
use App\Http\Repositories\Base\BarangayBusinessTypeRepository;

class BarangayBusinessTypeController extends Controller
{
    private $barangayBusinessTypeRepository;

    public function __construct()
    {
        $this->barangayBusinessTypeRepository = new BarangayBusinessTypeRepository;
    }
    public function index(Request $request)
    {
        $businessTypes = BarangayBusinessType::query();

        if ($request->has('search')) {
            $businessTypes->where('name', 'like', '%' . $request->input('search') . '%');
        }

        return ListResource::collection($businessTypes->paginate(10));
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $validated = $request->validate([
                'name' => ['bail', 'required', 'string', 'max:255', new UniqueName()],
            ]);

            $response = $this->barangayBusinessTypeRepository->store($validated);

            DB::commit();

            return $response;
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage(), 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Error storing business type: ' . $e->getMessage(),
            ], 500);
        }
    }


    public function update(Request $request, $tenant, $id)
    {
        DB::beginTransaction();
        try {

            $businessType = BarangayBusinessType::find($id);

            if (!$businessType) {
                return response()->json(['message' => 'Business type not found'], 404);
            }

            $validated = $request->validate([
                'name' => ['bail', 'required', 'string', 'max:255', new UniqueName($id)],
            ]);

            $response = $this->barangayBusinessTypeRepository->update($validated, $businessType);

            DB::commit();

            return $response;
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage(), 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Error storing business type: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function show($tenant, $id)
    {
        $businessType = BarangayBusinessType::find($id);

        if (!$businessType) {
            return response()->json(['message' => 'Business type not found'], 404);
        }

        return response()->json($businessType);
    }

    public function destroy($tenant, $id)
    {
        DB::beginTransaction();
        try {
            $businessType = BarangayBusinessType::find($id);

            if (!$businessType) {
                return response()->json(['message' => 'Business type not found'], 404);
            }

            $businessType->delete();

            DB::commit();

            return response()->json(['message' => 'Business type deleted successfully'], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Error deleting business type: ' . $e->getMessage()], 500);
        }
    }
}
