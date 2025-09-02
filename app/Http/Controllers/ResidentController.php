<?php

namespace App\Http\Controllers;

use App\Http\Resources\Resident\IdentificationListResource;
use Exception;
use App\FileStorage;
use App\PrimeXDrive;
use App\Models\Resident;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\BarangayDocument;
use App\Models\ResidentRelative;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\BarangayIdentification;
use App\Http\Requests\Resident\StoreRequest;
use App\Http\Requests\Resident\UpdateRequest;
use App\Http\Resources\Resident\ListResource;
use Illuminate\Validation\ValidationException;
use App\Http\Resources\Resident\ReportResource;
use App\Http\Repositories\Base\ResidentRepository;
use App\Http\Resources\Resident\ArchiveListResource;
use App\Http\Resources\Resident\GeneratedDocsResource;


class ResidentController extends Controller
{
    private $residentRepository;
    use FileStorage, PrimeXDrive;

    public function __construct()
    {
        $this->residentRepository = new ResidentRepository;
    }
    public function index(Request $request)
    {
        $query = Resident::query()
            ->when($request->filled('firstName'), function ($query) use ($request) {
                $query->where('first_name', 'like', '%' . $request->firstName . '%');
            })
            ->when($request->filled('middleName'), function ($query) use ($request) {
                $query->where('middle_name', 'like', '%' . $request->middleName . '%');
            })
            ->when($request->filled('lastName'), function ($query) use ($request) {
                $query->where('last_name', 'like', '%' . $request->lastName . '%');
            })
            ->when($request->filled('gender'), function ($query) use ($request) {
                $query->where('gender', $request->gender);
            })
            ->when($request->filled('isHousehold'), function ($query) use ($request) {
                $query->whereHas('information', function ($q) use ($request) {
                    $q->where('is_household', $request->isHousehold);
                });
            })
            ->when($request->filled('startDate') && $request->filled('endDate'), function ($query) use ($request) {
                $query->whereBetween('created_at', [
                    $request->startDate . ' 00:00:00',
                    $request->endDate . ' 23:59:59'
                ]);
            })
            ->with(['barangay', 'city', 'province'])
            ->orderBy('updated_at', 'desc');

        return ListResource::collection($query->paginate(10));
    }

    public function archives(Request $request)
    {
        $query = Resident::query()
            ->onlyTrashed()
            ->when($request->filled('firstName'), function ($query) use ($request) {
                $query->where('first_name', 'like', '%' . $request->firstName . '%');
            })
            ->when($request->filled('middleName'), function ($query) use ($request) {
                $query->where('middle_name', 'like', '%' . $request->middleName . '%');
            })
            ->when($request->filled('lastName'), function ($query) use ($request) {
                $query->where('last_name', 'like', '%' . $request->lastName . '%');
            })
            ->when($request->filled('gender'), function ($query) use ($request) {
                $query->where('gender', $request->gender);
            })
            ->when($request->filled('isHousehold'), function ($query) use ($request) {
                $query->whereHas('information', function ($q) use ($request) {
                    $q->where('is_household', $request->isHousehold);
                });
            })
            ->when($request->filled('startDate') && $request->filled('endDate'), function ($query) use ($request) {
                $query->whereBetween('created_at', [
                    $request->startDate . ' 00:00:00',
                    $request->endDate . ' 23:59:59'
                ]);
            })
            ->with(['barangay', 'city', 'province'])
            ->orderBy('deleted_at', 'desc');

        return ArchiveListResource::collection($query->paginate(10));
    }

    public function restore($tenant, $id)
    {
        DB::beginTransaction();
        try {
            $resident = Resident::onlyTrashed()->find($id);

            if (!$resident) {
                return response()->json(['message' => 'Resident not found'], 404);
            }

            $resident->restore();

            // Restore related soft-deleted information (if it exists)
            if ($resident->information()->withTrashed()->exists()) {
                $resident->information()->withTrashed()->first()->restore();
            }

            DB::commit();
            return response()->json([
                'message' => 'Resident restored successfully',
                'resident' => ListResource::make($resident)
            ], 200);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to restore resident',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function report(Request $request)
    {
        $query = Resident::query()
            ->when($request->filled('purok'), function ($query) use ($request) {
                $query->where('barangay_purok_id', $request->purok);
            })
            ->when($request->filled('street'), function ($query) use ($request) {
                $query->where('barangay_street_id', $request->street);
            })
            ->when($request->filled('gender'), function ($query) use ($request) {
                $query->where('gender', $request->gender);
            })
            ->when($request->filled('is_household'), function ($query) use ($request) {
                $query->whereHas('information', function ($q) use ($request) {
                    $q->where('is_household', $request->is_household === 'true' ? 1 : 0);
                });
            })
            ->when($request->filled('civil_status'), function ($query) use ($request) {
                $query->whereHas('information', function ($q) use ($request) {
                    $q->where('civil_status', $request->civil_status);
                });
            })
            ->when($request->filled('date_from') && $request->filled('date_to'), function ($query) use ($request) {
                $query->whereBetween('created_at', [
                    $request->date_from . ' 00:00:00',
                    $request->date_to . ' 23:59:59'
                ]);
            })
            ->with(['barangay', 'city', 'province'])
            ->orderBy('updated_at', 'desc');

        return ReportResource::collection($query->paginate(10));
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
            ->when($request->filled('id'), function ($query) use ($request) {
                $query->where('id', '!=', $request->id);
            })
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
            $this->deleteFileAndPhoto($resident->photo);
            $this->deleteFileAndPhoto($resident->information->left_thumbmark);
            $this->deleteFileAndPhoto($resident->information->right_thumbmark);
            $this->deleteFileAndPhoto($resident->information->signature);

            if ($resident->information->left_thumbmark) {
                $this->deletePDriveFile($resident->information->left_thumbmark);
            }

            if ($resident->information->right_thumbmark) {
                $this->deletePDriveFile($resident->information->right_thumbmark);
            }

            if ($resident->information->signature) {
                $this->deletePDriveFile($resident->information->signature);
            }

            if ($resident->photo) {
                $this->deletePDriveFile($resident->photo);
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

    public function generatedDocs(Request $request)
    {
        $documents = BarangayDocument::query()
            ->where('constituent_type_id', 2)
            ->orderBy('created_at', 'desc');

        return GeneratedDocsResource::collection($documents->paginate(10));
    }

    public function generatedIdentifications(Request $request)
    {
        $templates = BarangayIdentification::query()
            ->where('constituent_type_id', 1)
            ->orderBy('created_at', 'desc');

        return IdentificationListResource::collection($templates->paginate(10));
    }

    public function cases($tenant, $id)
    {
        return $this->residentRepository->cases($id);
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

    public function edit($tenant, $id)
    {
        return $this->residentRepository->edit($id);
    }

    public function contactInfo($tenant, $id)
    {
        return $this->residentRepository->contactInfo($id);
    }

    public function emergencyContact($tenant, $id)
    {
        return $this->residentRepository->emergencyContact($id);
    }

    public function documents($tenant, $id)
    {
        return $this->residentRepository->documents($id);
    }

    public function attachments($tenant, $id)
    {
        return $this->residentRepository->attachments($id);
    }

    public function relatives(Request $request, $tenant, $id)
    {
        return $this->residentRepository->relatives($id);
    }

    public function storeRelatives(Request $request, $tenant, $id)
    {
        DB::beginTransaction();
        try {
            $request->validate([
                'residents' => ['required', 'array'],
                'residents.*.id' => ['required', 'exists:residents,id'],
                'residents.*.relationship' => ['required', 'string', 'max:255', Rule::in(array_keys((new ResidentRelative())->relationships))],
            ]);

            $response = $this->residentRepository->storeRelatives($request, $id);

            DB::commit();

            return $response;
        } catch (ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Validation error: ' . $e->getMessage(),
                'errors' => $e->errors(),
            ], 422);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Error occurred while creating relatives: ' . $e->getMessage(),
            ], 500);
        }

    }

    public function removeRelative($tenant, $id, $relativeId)
    {
        return $this->residentRepository->removeRelative($id, $relativeId);
    }

    public function confirmCase(Request $request, $tenant, $id, $caseId)
    {
        DB::beginTransaction();
        try {
            $request->validate([
                'case' => ['required', 'array'],
            ]);

            $response = $this->residentRepository->confirmCase($request, $id, $caseId);

            DB::commit();

            return $response;
        } catch (ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Validation error: ' . $e->getMessage(),
                'errors' => $e->errors(),
            ], 422);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Error occurred while linking case: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function mismatchCase(Request $request, $tenant, $id, $caseId)
    {
        DB::beginTransaction();
        try {
            $request->validate([
                'case' => ['required', 'array'],
            ]);

            $response = $this->residentRepository->mismatchCase($request, $id, $caseId);

            DB::commit();

            return $response;
        } catch (ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Validation error: ' . $e->getMessage(),
                'errors' => $e->errors(),
            ], 422);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Error occurred while mismatching case: ' . $e->getMessage(),
            ], 500);
        }
    }
}
