<?php

namespace App\Http\Repositories\Base;

use App\FileStorage;
use App\Models\BarangayPurok;
use App\Models\Establishment;
use App\Models\BarangayStreet;
use Carbon\Carbon;

class EstablishmentRepository
{
    use FileStorage;
    public function store($request)
    {
        $newEstablishment = Establishment::create([
            'code' => $this->generateCode(),
            'province_id' => tenant('province_id'),
            'city_id' => tenant('city_id'),
            'barangay_id' => tenant('barangay_id'),
            'barangay_purok_id' => $request['purok'],
            'barangay_street_id' => $request['street'],
            'house_number' => strtoupper($request['house_number']),
            'address' => $this->getAddress(
                $request['purok'],
                $request['street'],
                $request['house_number']
            ),
            'name' => strtoupper($request['name']),
            'type' => $request['type'],
            'contact_no' => $request['contact_no'],
            'email' => strtolower($request['email']),
            'owner_name' => strtoupper($request['owner_name']),
            'owner_contact_no' => $request['owner_contact_no'],
            'owner_email' => strtolower($request['owner_email']),
            'owner_address' => strtoupper($request['owner_address']),
            'owner_photo' => $this->storeAndGetImgUrl(
                $request->file('owner_photo'),
                'establishment/owner'
            ),
            'created_by' => auth()->user()->id,
        ]);

        return response()->json([
            'message' => 'Establishment created successfully',
            'establishment' => $newEstablishment,
        ], 201);
    }

    public function update($request, Establishment $establishment)
    {
        $establishment->update([
            'province_id' => tenant('province_id'),
            'city_id' => tenant('city_id'),
            'barangay_id' => tenant('barangay_id'),
            'barangay_purok_id' => $request['purok'],
            'barangay_street_id' => $request['street'],
            'house_number' => strtoupper($request['house_number']),
            'address' => $this->getAddress(
                $request['purok'],
                $request['street'],
                $request['house_number']
            ),
            'name' => strtoupper($request['name']),
            'type' => $request['type'],
            'contact_no' => $request['contact_no'],
            'email' => strtolower($request['email']),
            'owner_name' => strtoupper($request['owner_name']),
            'owner_contact_no' => $request['owner_contact_no'],
            'owner_email' => strtolower($request['owner_email']),
            'owner_address' => strtoupper($request['owner_address']),
            'owner_photo' => $this->storeAndGetImgUrl(
                $request->file('owner_photo'),
                'establishment/owner',
                $establishment->owner_photo
            ),
            'created_by' => auth()->user()->id,
        ]);

        return response()->json([
            'message' => 'Establishment updated successfully',
            'establishment' => $establishment,
        ]);
    }

    public function generateCode()
    {
        $count = Establishment::where('barangay_id', tenant('barangay_id'))->withTrashed()->count();

        return 'EST-' . tenant()->barangay->psgc_code . '-' . leadingZeros($count + 1);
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
        $establishment = Establishment::find($id);

        if (!$establishment) {
            return response()->json(['message' => 'Establishment not found'], 404);
        }

        return response()->json([
            'id' => $establishment->id,
            'name' => $establishment->name,
            'purok' => $establishment->barangay_purok_id,
            'street' => $establishment->barangay_street_id,
            'type' => $establishment->type,
            'contact_no' => $establishment->contact_no,
            'house_number' => $establishment->house_number,
            'email' => $establishment->email,
            'owner_name' => $establishment->owner_name,
            'owner_contact_no' => $establishment->owner_contact_no,
            'owner_email' => $establishment->owner_email,
            'owner_address' => $establishment->owner_address,
            'owner_photo' => $establishment->owner_photo ? asset($establishment->owner_photo) : null,
        ]);
    }

    public function basicInfo($id)
    {
        $establishment = Establishment::find($id);

        if (!$establishment) {
            return response()->json(['message' => 'Establishment not found'], 404);
        }

        return response()->json([
            'id' => $establishment->id,
            'name' => $establishment->name,
            'owner_name' => $establishment->owner_name,
            'address' => $establishment->address,
            'photo' => $establishment->owner_photo ? asset($establishment->owner_photo) : null,
            'created_at' => $establishment->created_at
                ? Carbon::parse($establishment->created_at)->format('F, d Y')
                : null,
        ]);
    }

    public function businessInfo($id)
    {
        $establishment = Establishment::find($id);

        if (!$establishment) {
            return response()->json(['message' => 'Establishment not found'], 404);
        }

        return response()->json([
            'id' => $establishment->id,
            'name' => $establishment->name,
            'type' => $establishment->type,
            'contact_no' => $establishment->contact_no,
            'email' => $establishment->email,
            'purok' => $establishment->purok ? $establishment->purok->name : null,
            'street' => $establishment->street ? $establishment->street->name : null,
            'address' => $establishment->address,

            'owner_name' => $establishment->owner_name,
            'owner_contact_no' => $establishment->owner_contact_no,
            'owner_email' => $establishment->owner_email,
            'owner_address' => $establishment->owner_address,
        ]);
    }
}
