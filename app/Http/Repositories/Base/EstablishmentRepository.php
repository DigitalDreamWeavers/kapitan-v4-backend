<?php

namespace App\Http\Repositories\Base;

use App\FileStorage;
use App\Models\BarangayPurok;
use App\Models\Establishment;
use App\Models\BarangayStreet;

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
            'barangay_business_type_id' => $request['type'],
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
            'barangay_business_type_id' => $request['type'],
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
}
