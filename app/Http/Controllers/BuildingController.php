<?php

namespace App\Http\Controllers;

use App\FileStorage;
use App\Models\Building;
use App\PrimeXDrive;
use Illuminate\Http\Request;
use App\Models\BarangayPurok;
use App\Models\BarangayStreet;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\Building\StoreRequest;
use App\Http\Requests\Building\UpdateRequest;
use App\Http\Resources\Building\ListResource;
use App\Http\Repositories\Base\BuildingRepository;

class BuildingController extends Controller
{
    use FileStorage, PrimeXDrive;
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
            ->when($request->filled('startDate') && $request->filled('endDate'), function ($query) use ($request) {
                $query->whereBetween('created_at', [
                    $request->startDate . ' 00:00:00',
                    $request->endDate . ' 23:59:59'
                ]);
            })
            ->orderBy('updated_at', 'desc');

        return ListResource::collection($query->paginate(10));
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

            $this->deleteFileAndPhoto($building->owner_photo);

            if ($building->owner_photo) {
                $this->deletePDriveFile($building->owner_photo);
            }

            $building->delete();

            DB::commit();
            return response()->json(['message' => 'Building deleted successfully'], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Error deleting building: ' . $e->getMessage()], 500);
        }
    }

    public function getPuroks()
    {
        $puroks = BarangayPurok::all();

        return response()->json($puroks->map(function ($purok) {
            return [
                'id' => $purok->id,
                'name' => $purok->name,
            ];
        }));
    }

    public function getStreets()
    {
        $streets = BarangayStreet::all();

        return response()->json($streets->map(function ($street) {
            return [
                'id' => $street->id,
                'name' => $street->name,
            ];
        }));
    }

    public function edit($tenant, $id)
    {
        return $this->buildingRepository->edit($id);
    }

    public function basicInfo($tenant, $id)
    {
        return $this->buildingRepository->basicInfo($id);
    }

    public function buildingInfo($tenant, $id)
    {
        return $this->buildingRepository->buildingInfo($id);
    }

    public function logs($tenant, $id)
    {
        $building = Building::find($id);

        if (!$building) {
            return response()->json(['message' => 'Building not found'], 404);
        }

        $logs = $building->activities()->orderBy('created_at', 'desc')->get();

        return response()->json($logs);
    }

     public function ownerContactInfo($tenant, $id)
    {
        return $this->buildingRepository->ownerContactInfo($id);
    }
}
