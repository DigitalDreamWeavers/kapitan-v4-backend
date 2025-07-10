<?php

namespace App\Http\Repositories\Base;

use Carbon\Carbon;
use App\FileStorage;
use App\Models\Building;
use App\Models\BarangayPurok;
use App\Models\BarangayStreet;

class BuildingRepository
{
    use FileStorage;
    public function store($request)
    {
        $newBuilding = Building::create([
            'code' => $this->generateCode(),
            'province_id' => tenant('province_id'),
            'city_id' => tenant('city_id'),
            'barangay_id' => tenant('barangay_id'),
            'barangay_purok_id' => $request['purok'],
            'barangay_street_id' => $request['street'],
            'classification' => $request['classification'],
            'house_number' => strtoupper($request['house_number']),
            'address' => $this->getAddress(
                $request['purok'],
                $request['street'],
                $request['house_number']
            ),
            'landmark_north' => strtoupper($request['landmark_north']),
            'landmark_south' => strtoupper($request['landmark_south']),
            'landmark_east' => strtoupper($request['landmark_east']),
            'landmark_west' => strtoupper($request['landmark_west']),
            'size' => strtoupper($request['size']),
            'owner_name' => strtoupper($request['owner_name']),
            'owner_contact_no' => $request['owner_contact_no'],
            'owner_email' => strtolower($request['owner_email']),
            'owner_address' => strtoupper($request['owner_address']),
            'owner_photo' => $this->storeAndGetImgUrl(
                $request['owner_photo'],
                'building/owner'
            ),
            'created_by' => auth()->user()->id,
        ]);


        return response()->json([
            'message' => 'Building created successfully',
            'building' => $newBuilding,
        ], 201);
    }

    public function update($request, Building $building)
    {
        $building->update([
            'province_id' => tenant('province_id'),
            'city_id' => tenant('city_id'),
            'barangay_id' => tenant('barangay_id'),
            'barangay_purok_id' => $request['purok'],
            'barangay_street_id' => $request['street'],
            'classification' => $request['classification'],
            'house_number' => strtoupper($request['house_number']),
            'address' => $this->getAddress(
                $request['purok'],
                $request['street'],
                $request['house_number']
            ),
            'landmark_north' => strtoupper($request['landmark_north']),
            'landmark_south' => strtoupper($request['landmark_south']),
            'landmark_east' => strtoupper($request['landmark_east']),
            'landmark_west' => strtoupper($request['landmark_west']),
            'size' => strtoupper($request['size']),
            'owner_name' => strtoupper($request['owner_name']),
            'owner_contact_no' => $request['owner_contact_no'],
            'owner_email' => strtolower($request['owner_email']),
            'owner_address' => strtoupper($request['owner_address']),
            'owner_photo' => $this->storeAndGetImgUrl(
                $request['owner_photo'],
                'building/owner',
                $building->owner_photo
            ),
            'updated_by' => auth()->user()->id,
        ]);


        return response()->json([
            'message' => 'Building updated successfully',
            'building' => $building,
        ], 201);
    }

    public function generateCode()
    {
        $count = Building::where('barangay_id', tenant('barangay_id'))->withTrashed()->count();

        return 'BUI-' . tenant()->barangay->psgc_code . '-' . leadingZeros($count + 1);
    }

    private function getAddress($purokId, $streetId, $houseNumber)
    {
        $address = '';

        if ($houseNumber) {
            $address .= $houseNumber . ', ';
        }

        if ($streetId) {
            $street = BarangayStreet::find($streetId);
            $address .= $street->name . ', ';
        }

        if ($purokId) {
            $purok = BarangayPurok::find($purokId);
            $address .= $purok->name . ', ';
        }

        $address .= tenant()->barangay->name . ', ';
        $address .= tenant()->city->name . ', ';
        $address .= tenant()->province->name . ', ';

        return rtrim(strtoupper($address), ', ');
    }


    private function storeAndGetImgUrl($uploadedFile, $path, $existingPhotoPath = null)
    {
        $photoPath = $existingPhotoPath;

        if ($uploadedFile) {

            if ($existingPhotoPath) {
                // Delete old photo if exists
                $this->deleteFile($existingPhotoPath);
            }

            $photo = $uploadedFile;
            $fileName = randomFileName();
            $filePath = randomFilePath($path, $fileName);

            $photoPath = $this->saveFile(
                $filePath,
                $photo,
                true
            );
        }

        return $photoPath;
    }

    public function edit($id)
    {
        $building = Building::find($id);

        if (!$building) {
            return response()->json(['message' => 'Building not found'], 404);
        }

        return response()->json([
            'id' => $building->id,
            'purok' => $building->barangay_purok_id,
            'street' => $building->barangay_street_id,
            'house_number' => $building->house_number,
            'classification' => $building->classification,
            'landmark_north' => $building->landmark_north,
            'landmark_south' => $building->landmark_south,
            'landmark_east' => $building->landmark_east,
            'landmark_west' => $building->landmark_west,
            'size' => $building->size,
            'owner_name' => $building->owner_name,
            'owner_contact_no' => $building->owner_contact_no,
            'owner_email' => $building->owner_email,
            'owner_address' => $building->owner_address,
            'owner_photo' => $building->owner_photo ? asset('/storage/' . $building->owner_photo) : null,
        ]);
    }

    public function basicInfo($id)
    {
        $building = Building::find($id);

        if (!$building) {
            return response()->json(['message' => 'Building not found'], 404);
        }

        return response()->json([
            'id' => $building->id,
            'photo' => $building->owner_photo ? asset($building->owner_photo) : null,
            'name' => $building->owner_name,
            'address' => $building->address,
            'created_at' => $building->created_at
                ? Carbon::parse($building->created_at)->format('F, d Y')
                : null,
        ]);
    }

    public function buildingInfo($id)
    {
        $building = Building::find($id);

        if (!$building) {
            return response()->json(['message' => 'Building not found'], 404);
        }

        return response()->json([
            'id' => $building->id,
            'classification' => $building->classification ? $building->classifications[$building->classification] : 'N/A',
            'size' => $building->size,
            'purok' => $building->barangay_purok_id ? $building->purok->name : null,
            'street' => $building->barangay_street_id ? $building->street->name : null,
            'address' => $building->address,
            'landmark_north' => $building->landmark_north,
            'landmark_south' => $building->landmark_south,
            'landmark_east' => $building->landmark_east,
            'landmark_west' => $building->landmark_west,

            'owner_name' => $building->owner_name,
            'owner_contact_no' => $building->owner_contact_no,
            'owner_email' => $building->owner_email,
            'owner_address' => $building->owner_address,
        ]);
    }
}
