<?php

namespace App\Http\Controllers\Resident;

use App\Http\Resources\Resident\AssistanceListResource;
use DB;
use Exception;
use Carbon\Carbon;
use App\FileStorage;
use App\PrimeXDrive;
use App\Models\Resident;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Resident\AssistanceStoreRequest;
use App\Http\Requests\Resident\AssistanceUpdateRequest;

class ResidentAssistance extends Controller
{
    use FileStorage, PrimeXDrive;

    public function index(Request $request, $tenant, $id)
    {
        $resident = Resident::find($id);

        if (!$resident) {
            return response()->json(['message' => 'Resident not found.'], 404);
        }

        $assistances = $resident->assistances()->paginate(10);

        return AssistanceListResource::collection($assistances);
    }

    public function store(AssistanceStoreRequest $request, $tenant, $id)
    {
        DB::beginTransaction();
        try {
            $resident = Resident::find($id);

            if (!$resident) {
                return response()->json(['message' => 'Resident not found.'], 404);
            }

            $request->validated();

            $newAssistance = $resident->assistances()->create([
                'resident_id' => $resident->id,
                'barangay_profile_id' => tenant('id'),
                'description' => $request->description,
                'remarks' => $request->remarks,
                'date_received' => $request->date_received,
                'photo' => $this->saveFileAndPhoto(
                    "residents/assistances/photos/",
                    $request
                ),
                'created_by' => auth()->id(),
            ]);

            if ($request->hasFile('photo')) {
                $this->uploadPDriveFile([
                    'folder' => 'resident-assistances-photos',
                    'path' => $newAssistance->photo,
                    'name' => $resident->fullName() . '-assistance-' . Carbon::now()->format('Y-m-d_H-i-s'),
                    'size' => getFileSizeInMB($request),
                    'current_path' => null,
                    'mime_type' => $request->file('photo')->getClientMimeType(),
                ]);
            }

            DB::commit();
            return response()->json([
                'message' => 'Assistance created successfully.',
                'data' => $newAssistance
            ], 201);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Error occurred while creating assistance: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function show($tenant, $residentId, $id)
    {
        $assistance = Resident::find($residentId);

        if (!$assistance) {
            return response()->json(['message' => 'Assistance not found.'], 404);
        }

        $assistance = $assistance->assistances()->find($id);

        if (!$assistance) {
            return response()->json(['message' => 'Assistance not found.'], 404);
        }

        return response()->json([
            'id' => $assistance->id,
            'date_received' => $assistance->date_received,
            'description' => $assistance->description,
            'remarks' => $assistance->remarks,
            'photo' => $assistance->photo ? getDOAsset($assistance->photo) : null,
        ]);
    }

    public function update(AssistanceUpdateRequest $request, $tenant, $residentId, $id)
    {
        DB::beginTransaction();
        try {
            $resident = Resident::find($residentId);

            if (!$resident) {
                return response()->json(['message' => 'Resident not found.'], 404);
            }

            $assistance = $resident->assistances()->find($id);

            if (!$assistance) {
                return response()->json(['message' => 'Assistance not found.'], 404);
            }

            $currentPhoto = $assistance->photo;

            $request->validated();

            $assistance->update([
                'description' => $request->description,
                'remarks' => $request->remarks,
                'date_received' => $request->date_received,
                'photo' => $this->updateFileAndPhoto(
                    $request,
                    $currentPhoto,
                    "residents/assistances/photos/",
                ),
                'updated_by' => auth()->id(),
            ]);

            if ($request->hasFile('photo')) {
                $this->uploadPDriveFile([
                    'folder' => 'resident-assistances-photos',
                    'path' => $assistance->photo,
                    'name' => $resident->fullName() . '-assistance-' . Carbon::now()->format('Y-m-d_H-i-s'),
                    'size' => getFileSizeInMB($request),
                    'current_path' => $currentPhoto,
                    'mime_type' => $request->file('photo')->getClientMimeType(),
                ]);
            }

            DB::commit();

            return response()->json([
                'message' => 'Assistance updated successfully.',
                'data' => $assistance
            ]);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Error occurred while updating assistance: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function destroy($tenant, $residentId, $id)
    {
        DB::beginTransaction();
        try {
            $resident = Resident::find($residentId);

            if (!$resident) {
                return response()->json(['message' => 'Resident not found.'], 404);
            }

            $assistance = $resident->assistances()->find($id);

            if (!$assistance) {
                return response()->json(['message' => 'Assistance not found.'], 404);
            }

            $this->deleteFileAndPhoto($assistance->photo);
            $this->deletePDriveFile($assistance->photo);

            $assistance->delete();

            DB::commit();
            return response()->json(['message' => 'Assistance deleted successfully.']);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Error occurred while deleting assistance: ' . $e->getMessage(),
            ], 500);
        }
    }
}
