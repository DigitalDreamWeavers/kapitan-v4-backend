<?php

namespace App\Http\Controllers\Resident;

use DB;
use Carbon\Carbon;
use App\Models\Pet;
use App\FileStorage;
use App\PrimeXDrive;
use App\Models\Resident;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Resources\Resident\PetResource;
use App\Http\Requests\Resident\StorePetRequest;
use App\Http\Requests\Resident\UpdatePetRequest;

class PetController extends Controller
{
    use FileStorage, PrimeXDrive;
    /**
     * Display a listing of the resource.
     */
    use FileStorage;
    public function index($tenant, $id)
    {
        $resident = Resident::find($id);

        if (!$resident) {
            return response()->json(['message' => 'Resident not found.'], 404);
        }

        $pets = $resident->pets()->paginate(10);

        return PetResource::collection($pets);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePetRequest $request, $tenant, $id)
    {
        DB::beginTransaction();
        try {
            //
            $resident = Resident::find($id);

            if (!$resident) {
                return response()->json(['message' => 'Resident not found.'], 404);
            }

            $validated = $request->validated();
            $filePath = $this->saveFileAndPhoto("residents/pets/photos/", $request);
            if ($filePath) {
                $validated['photo'] = $filePath;
            }

            $response = $resident->pets()->create($validated);

            if ($request->hasFile('photo')) {
                $this->uploadPDriveFile([
                    'folder' => 'resident-pets',
                    'path' => $response->photo,
                    'name' => $response->name . '-' . Carbon::now()->format('Y-m-d_H-i-s'),
                    'size' => getFileSizeInMB($request),
                    'current_path' => null,
                    'mime_type' => $request->file('photo')->getClientMimeType(),
                ]);
            }

            DB::commit();
            return new PetResource($response);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error storing pet: " . $e->getMessage());
            return response()->json(['message' => 'Error storing pet.' . $e->getMessage()], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($tenant, string $id, $petId)
    {
        //
        $resident = Resident::find($id);

        if (!$resident) {
            return response()->json(['message' => 'Resident not found.'], 404);
        }

        $pet = $resident->pets()->find($petId);

        if (!$pet) {
            return response()->json(['message' => 'Pet not found.'], 404);
        }

        return new PetResource($pet);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePetRequest $request, $tenant, $id, $petId)
    {
        //
        DB::beginTransaction();
        try {
            $resident = Resident::find($id);

            if (!$resident) {
                return response()->json(['message' => 'Resident not found.'], 404);
            }

            $pet = $resident->pets()->find($petId);

            $currentPhoto = $pet->photo;

            if (!$pet) {
                return response()->json(['message' => 'Pet not found.'], 404);
            }

            $validated = $request->validated();
            $newPhotoPath = $this->updateFileAndPhoto($request, $pet->photo, "residents/pets/photos/");
            if ($newPhotoPath)
                $validated['photo'] = $newPhotoPath;

            $pet->update($validated);

            if ($request->hasFile('photo')) {
                $this->uploadPDriveFile([
                    'folder' => 'resident-pets',
                    'path' => $pet->photo,
                    'name' => $pet->name . '-' . Carbon::now()->format('Y-m-d_H-i-s'),
                    'size' => getFileSizeInMB($request),
                    'current_path' => $currentPhoto,
                    'mime_type' => $request->file('photo')->getClientMimeType(),
                ]);
            }

            DB::commit();
            return new PetResource($pet);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error updating pet: " . $e->getMessage());
            return response()->json(['message' => 'Error updating pet.' . $e->getMessage()], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($tenant, $id, $petId)
    {
        //
        DB::beginTransaction();
        try {
            $resident = Resident::find($id);

            if (!$resident) {
                return response()->json(['message' => 'Resident not found.'], 404);
            }

            $pet = $resident->pets()->find($petId);

            Log::info("pet {$id}");
            if (!$pet) {
                return response()->json([
                    'message' => 'Pet not found.'
                ], 404);
            }
            $this->deleteFileAndPhoto($pet->photo);
            $this->deletePDriveFile($pet->photo);
            $pet->delete();

            DB::commit();
            return response()->json([
                'message' => 'Pet deleted successfully.'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error deleting pet: " . $e->getMessage());
            return response()->json(['message' => 'Error deleting pet.'], 500);
        }

    }
}
