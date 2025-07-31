<?php

namespace App\Http\Controllers;

use App\Http\Resources\BarangayPersonnel\IdentificationListResource;
use DB;
use App\FileStorage;
use App\PrimeXDrive;
use Illuminate\Http\Request;
use App\Models\BarangayIdentification;
use App\Http\Requests\BarangayPersonnel\StoreRequest;
use App\Http\Requests\BarangayPersonnel\UpdateRequest;
use App\Http\Resources\BarangayPersonnel\ListResource;
use App\Http\Repositories\Base\BarangayPersonnelRepository;

class BarangayPersonnelController extends Controller
{
    use FileStorage, PrimeXDrive;
    private $barangayPersonnelRepository;

    public function __construct()
    {
        $this->barangayPersonnelRepository = new BarangayPersonnelRepository;
    }

    public function index(Request $request)
    {
        $personnels = tenant()->personnels()
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return ListResource::collection($personnels);
    }

    public function store(StoreRequest $request)
    {
        DB::beginTransaction();
        try {
            $request->validated();

            $response = $this->barangayPersonnelRepository->store($request);

            DB::commit();

            return $response;
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function show($tenant, $id)
    {
        $personnel = tenant()->personnels()->find($id);

        if (!$personnel) {
            return response()->json(['message' => 'Personnel not found'], 404);
        }

        return response()->json($personnel);
    }

    public function update(UpdateRequest $request, $tenant, $id)
    {
        DB::beginTransaction();
        try {
            $personnel = tenant()->personnels()->find($id);

            if (!$personnel) {
                return response()->json(['message' => 'Personnel not found'], 404);
            }

            $response = $this->barangayPersonnelRepository->update($personnel, $request);

            DB::commit();

            return $response;
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function destroy($tenant, $id)
    {
        DB::beginTransaction();
        try {
            $personnel = tenant()->personnels()->find($id);

            if (!$personnel) {
                return response()->json(['message' => 'Personnel not found'], 404);
            }

            $this->deleteFileAndPhoto($personnel->photo);
            $this->deletePDriveFile($personnel->photo);
            $personnel->delete();

            DB::commit();

            return response()->json(['message' => 'Personnel deleted successfully.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function generatedIdentifications(Request $request)
    {
        $templates = BarangayIdentification::query()
            ->where('constituent_type_id', 2)
            ->orderBy('created_at', 'desc');

        return IdentificationListResource::collection($templates->paginate(10));
    }
}
