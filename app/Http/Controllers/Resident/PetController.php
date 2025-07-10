<?php

namespace App\Http\Controllers\Resident;

use App\FileStorage;
use App\Http\Controllers\Controller;
use App\Http\Requests\Resident\StorePetRequest;
use App\Http\Requests\Resident\UpdatePetRequest;
use App\Http\Resources\Resident\PetResource;
use App\Models\Pet;
use App\Models\Resident;
use DB;
use Illuminate\Support\Facades\Log;

class PetController extends Controller
{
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

            DB::commit();
            return new PetResource($response);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error storing pet: " . $e->getMessage());
            return response()->json(['message' => 'Error storing pet.'], 500);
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

            if (!$pet) {
                return response()->json(['message' => 'Pet not found.'], 404);
            }

            $validated = $request->validated();
            $newPhotoPath = $this->updateFileAndPhoto($request, $pet->photo, "residents/pets/photos/");
            if ($newPhotoPath)
                $validated['photo'] = $newPhotoPath;


            $pet->update($validated);
            DB::commit();
            return new PetResource($pet);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error updating pet: " . $e->getMessage());
            return response()->json(['message' => 'Error updating pet.'], 500);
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
