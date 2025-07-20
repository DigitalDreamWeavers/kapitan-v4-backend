<?php

namespace App\Http\Repositories\Base;

use Carbon\Carbon;
use App\FileStorage;
use App\PrimeXDrive;
use App\Models\Building;
use App\Models\BarangayPurok;
use App\Models\BarangayStreet;
use App\Http\Resources\BarangayDocument\ListResource;
use App\Http\Resources\BarangayAttachment\ListResource as AttachmentListResource;

class BuildingRepository
{
    use FileStorage, PrimeXDrive;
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
            'latitude' => $request['latitude'] ?? null,
            'longitude' => $request['longitude'] ?? null,
            'landmark_north' => strtoupper($request['landmark_north']),
            'landmark_south' => strtoupper($request['landmark_south']),
            'landmark_east' => strtoupper($request['landmark_east']),
            'landmark_west' => strtoupper($request['landmark_west']),
            'size' => strtoupper($request['size']),
            'owner_name' => strtoupper($request['owner_name']),
            'owner_contact_no' => $request['owner_contact_no'],
            'owner_email' => strtolower($request['owner_email']),
            'owner_address' => strtoupper($request['owner_address']),
            'owner_photo' => $this->saveFileAndPhoto(
                'building/owner',
                $request,
                'owner_photo'
            ),
            'created_by' => auth()->user()->id,
        ]);

        if ($request->hasFile('owner_photo')) {
            $this->uploadPDriveFile(
                [
                    'folder' => 'building-owners',
                    'path' => $newBuilding->owner_photo,
                    'name' => $newBuilding->owner_name . '-' . Carbon::now()->format('Y-m-d_H-i-s'),
                    'size' => getFileSizeInMB($request, 'owner_photo'),
                    'current_path' => null,
                    'mime_type' => $request->file('owner_photo')->getClientMimeType(),
                ]
            );
        }


        return response()->json([
            'message' => 'Building created successfully',
            'building' => $newBuilding,
        ], 201);
    }

    public function update($request, Building $building)
    {
        $currentOwnerPhoto = $building->owner_photo;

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
            'latitude' => $request['latitude'] ?? null,
            'longitude' => $request['longitude'] ?? null,
            'landmark_north' => strtoupper($request['landmark_north']),
            'landmark_south' => strtoupper($request['landmark_south']),
            'landmark_east' => strtoupper($request['landmark_east']),
            'landmark_west' => strtoupper($request['landmark_west']),
            'size' => strtoupper($request['size']),
            'owner_name' => strtoupper($request['owner_name']),
            'owner_contact_no' => $request['owner_contact_no'],
            'owner_email' => strtolower($request['owner_email']),
            'owner_address' => strtoupper($request['owner_address']),
            'owner_photo' => $this->updateFileAndPhoto(
                $request,
                $building->owner_photo,
                'building/owner',
                'owner_photo'
            ),
            'updated_by' => auth()->user()->id,
        ]);

        if ($request->hasFile('owner_photo')) {
            $this->uploadPDriveFile(
                [
                    'folder' => 'building-owners',
                    'path' => $building->owner_photo,
                    'name' => $building->owner_name . '-' . Carbon::now()->format('Y-m-d_H-i-s'),
                    'size' => getFileSizeInMB($request, 'owner_photo'),
                    'current_path' => $currentOwnerPhoto,
                    'mime_type' => $request->file('owner_photo')->getClientMimeType(),
                ]
            );
        }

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
            'latitude' => $building->latitude,
            'longitude' => $building->longitude,
            'landmark_north' => $building->landmark_north,
            'landmark_south' => $building->landmark_south,
            'landmark_east' => $building->landmark_east,
            'landmark_west' => $building->landmark_west,
            'size' => $building->size,
            'owner_name' => $building->owner_name,
            'owner_contact_no' => $building->owner_contact_no,
            'owner_email' => $building->owner_email,
            'owner_address' => $building->owner_address,
            'owner_photo' => $building->owner_photo ? getDOAsset($building->owner_photo) : null,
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
            'photo' => $building->owner_photo ? getDOAsset($building->owner_photo) : null,
            'name' => $building->owner_name,
            'address' => $building->address,
            'latitude' => $building->latitude,
            'longitude' => $building->longitude,
            'lates_transaction' => $building->latestTransaction() ? $building->latestTransaction()->created_at->diffForHumans() : 'N/A',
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
            'code' => $building->code,
            'classification' => $building->classification ? $building->classifications[$building->classification] : 'N/A',
            'size' => $building->size,
            'purok' => $building->barangay_purok_id ? $building->purok->name : null,
            'street' => $building->barangay_street_id ? $building->street->name : null,
            'address' => $building->address,
            'latitude' => $building->latitude,
            'longitude' => $building->longitude,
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

    public function ownerContactInfo($id)
    {
        $building = Building::find($id);

        if (!$building) {
            return response()->json(['message' => 'Building not found'], 404);
        }

        return response()->json([
            'id' => $building->id,
            'owner_name' => $building->owner_name,
            'owner_contact_no' => $building->owner_contact_no,
        ]);
    }

    public function documents($id)
    {
        $building = Building::find($id);

        if (!$building) {
            return response()->json([
                'message' => 'Building not found'
            ], 404);
        }

        return ListResource::collection($building->documents()->orderBy('created_at', 'desc')->paginate(10));
    }

    public function attachments($id)
    {
        $building = Building::find($id);

        if (!$building) {
            return response()->json([
                'message' => 'Building not found'
            ], 404);
        }

        return AttachmentListResource::collection($building->attachments()->orderBy('created_at', 'desc')->paginate(10));
    }
}
