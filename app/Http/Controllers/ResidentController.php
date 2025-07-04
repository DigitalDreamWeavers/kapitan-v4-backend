<?php

namespace App\Http\Controllers;

use App\Http\Requests\Resident\UpdateRequest;
use Exception;
use App\Models\Resident;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\Resident\StoreRequest;
use App\Http\Resources\Resident\ListResource;
use App\Http\Repositories\Base\ResidentRepository;

class ResidentController extends Controller
{
    private $residentRepository;

    public function __construct()
    {
        $this->residentRepository = new ResidentRepository;
    }
    public function index(Request $request)
    {
        $query = Resident::query()
            ->when($request->filled('first_name'), function ($query) use ($request) {
                $query->where('first_name', 'like', '%' . $request->first_name . '%');
            })
            ->when($request->filled('middle_name'), function ($query) use ($request) {
                $query->where('middle_name', 'like', '%' . $request->middle_name . '%');
            })
            ->when($request->filled('last_name'), function ($query) use ($request) {
                $query->where('last_name', 'like', '%' . $request->last_name . '%');
            })
            ->when($request->filled('gender'), function ($query) use ($request) {
                $query->where('gender', $request->gender);
            })
            ->when($request->filled('is_household'), function ($query) use ($request) {
                $query->whereHas('information', function ($q) use ($request) {
                    $q->where('is_household', $request->is_household);
                });
            })
            ->when($request->filled('start_date') && $request->filled('end_date'), function ($query) use ($request) {
                $query->whereBetween('created_at', [
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59'
                ]);
            })
            ->with(['barangay', 'city', 'province'])
            ->orderBy('updated_at', 'desc');

        return ListResource::collection($query->paginate(10));
    }

    public function store(StoreRequest $request)
    {
        DB::beginTransaction();
        try {
            $request->validated();

            $response = $this->residentRepository->store($request);

            DB::commit();

            return $response;
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Error occurred while storing resident: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function update(UpdateRequest $request, $tenant, $id)
    {
        DB::beginTransaction();
        try {
            $resident = Resident::find($id);

            if (!$resident) {
                return response()->json([
                    'message' => 'Resident not found',
                ], 404);
            }

            $request->validated();

            $response = $this->residentRepository->update($request, $resident);

            DB::commit();

            return $response;

        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Error occurred while updating resident: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function checkExistingResident(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'date_of_birth' => 'required|date',
        ]);

        $existingResident = Resident::whereRaw('LOWER(first_name) = ?', [strtolower($request->first_name)])
            ->whereRaw('LOWER(middle_name) = ?', [strtolower($request->middle_name)])
            ->whereRaw('LOWER(last_name) = ?', [strtolower($request->last_name)])
            ->whereDate('date_of_birth', \Carbon\Carbon::parse($request->date_of_birth))
            ->first();


        if ($existingResident) {
            return response()->json([
                'message' => "Resident already exists.",
                'resident' => ListResource::make($existingResident)
            ], 422);
        } else {
            return response()->json(['exists' => "Resident does not exist."]);
        }
    }

    public function show($tenant, $id)
    {
        $resident = Resident::with(['barangay', 'city', 'province'])
            ->find($id);

        if (!$resident) {
            return response()->json([
                'message' => 'Resident not found',
            ], 404);

        }

        return response()->json($resident);
    }

    public function destroy($tenant, $id)
    {
        DB::beginTransaction();
        try {
            $resident = Resident::find($id);

            if (!$resident) {
                return response()->json([
                    'message' => 'Resident not found',
                ], 404);
            }

            $resident->information->delete();

            $resident->delete();

            DB::commit();

            return response()->json([
                'message' => 'Resident deleted successfully',
            ]);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Error occurred while deleting resident: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function activities($tenant, $id)
    {
        $resident = Resident::find($id);

        if (!$resident) {
            return response()->json([
                'message' => 'Resident not found',
            ], 404);
        }

        $activities = $resident->activities()
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return response()->json(
            $activities,
        );
    }

    public function basicInfo($tenant, $id)
    {
        return $this->residentRepository->basicInfo($id);
    }

    public function personalInfo($tenant, $id)
    {
        return $this->residentRepository->personalInfo($id);
    }

    public function logs($tenant, $id)
    {
        return $this->residentRepository->logs($id);
    }

    public function locations()
    {
        return $this->residentRepository->locations();
    }
}
