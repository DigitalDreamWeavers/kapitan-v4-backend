<?php

namespace App\Http\Controllers\Resident;

use App\FileStorage;
use App\Http\Controllers\Controller;
use App\Http\Requests\Resident\StorePetRequest;
use App\Http\Requests\Resident\UpdatePetRequest;
use App\Http\Resources\Resident\PetResource;
use App\Models\Pet;
use Illuminate\Support\Facades\Log;

class PetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    use FileStorage;
    public function index($tenant, $id)
    {
        $pets = Pet::where('resident_id', $id)->paginate(10);

        return PetResource::collection($pets);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePetRequest $request)
    {
        //

        $validated = $request->validated();
        $filePath = $this->saveFileAndPhoto("residents/pets/photos/", $request);
        if ($filePath) {
            $validated['photo'] = $filePath;
        }

        $response = Pet::create($validated);
        return new PetResource($response);
    }

    /**
     * Display the specified resource.
     */
    public function show($tenant, string $id)
    {
        //

        $pet = Pet::find($id);

        if (!$pet) {
            return response()->json(['message' => 'Pet not found.'], 404);
        }

        return new PetResource($pet);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePetRequest $request, $tenant, string $id)
    {
        //

        $pet = Pet::find($id);
        $request = $request->validated();
        $newPhotoPath = $this->updateFileAndPhoto($request, $pet->photo, "residents/pets/photos/");
        if ($newPhotoPath) $request['photo'] =  $newPhotoPath;
        $response =  $pet->update($request);
        return new PetResource($response);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($tenant, $id)
    {
        //

        $pet = Pet::find($id);
        Log::info("pet {$id}");
        if (!$pet) {
            return response()->json([
                'message' => 'Pet not found.'
            ], 404);
        }
        $this->deleteFileAndPhoto($pet->photo);
        $pet->delete();

        return response()->json([
            'message' => 'Pet deleted successfully.'
        ]);
    }
}
