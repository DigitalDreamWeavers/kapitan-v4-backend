<?php

namespace App\Http\Controllers;

use App\Http\Requests\Building\UpdateRequest;
use App\Models\Building;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\Building\StoreRequest;
use App\Http\Repositories\Base\BuildingRepository;

class BuildingController extends Controller
{
    private $buildingRepository;

    public function __construct()
    {
        $this->buildingRepository = new BuildingRepository;
    }

    public function index(Request $request)
    {
        $query = Building::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('owner_name', 'like', '%' . $request->search . '%')
                    ->orWhere('address', 'like', '%' . $request->search . '%');
            })
            ->when($request->filled('start_date') && $request->filled('end_date'), function ($query) use ($request) {
                $query->whereBetween('created_at', [
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59'
                ]);
            })
            ->orderBy('updated_at', 'desc');

        return response()->json($query->paginate(10));
    }

    public function store(StoreRequest $request)
    {
        DB::beginTransaction();
        try {
            $request->validated();

            $response = $this->buildingRepository->store($request);

            DB::commit();

            return $response;
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Error storing building: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function update(UpdateRequest $request, $tenant, $id)
    {
        DB::beginTransaction();
        try {
            $building = Building::find($id);

            if (!$building) {
                return response()->json(['message' => 'Building not found'], 404);
            }

            $request->validated();

            $response = $this->buildingRepository->update($request, $building);

            DB::commit();

            return $response;
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Error updating building: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function show($tenant, $id)
    {
        $building = Building::find($id);

        if (!$building) {
            return response()->json(['message' => 'Building not found'], 404);
        }

        return response()->json($building);
    }

    public function destroy($tenant, $id)
    {
        DB::beginTransaction();
        try {
            $building = Building::find($id);

            if (!$building) {
                return response()->json(['message' => 'Building not found'], 404);
            }

            $building->delete();

            DB::commit();
            return response()->json(['message' => 'Building deleted successfully'], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Error deleting building: ' . $e->getMessage()], 500);
        }
    }
}
