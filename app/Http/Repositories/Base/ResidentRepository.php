<?php

namespace App\Http\Repositories\Base;

use App\FileStorage;
use App\Models\BarangayPurok;
use App\Models\BarangayStreet;
use App\Models\Resident;
use App\Models\ResidentInformation;

class ResidentRepository
{
    use FileStorage;
    public function store($request)
    {
        $resident = Resident::create([
            'code' => $this->generateCode(),
            'first_name' => strtoupper($request['first_name']),
            'middle_name' => strtoupper($request['middle_name']),
            'last_name' => strtoupper($request['last_name']),
            'suffix' => strtoupper($request['suffix']),
            'gender' => $request['gender'],
            'date_of_birth' => $request['date_of_birth'],
            'photo' => $this->storeAndGetImgUrl(
                $request->file('photo'),
                'resident/photo'
            ),
            'contact_no' => $request['contact_no'],
            'email' => $request['email'],
            'house_number' => $request['house_number'],
            'address' => $this->getAddress(
                $request['purok'],
                $request['street'],
                $request['house_number']
            ),
            'barangay_purok_id' => $request['purok'],
            'barangay_street_id' => $request['street'],
            'barangay_id' => tenant('barangay_id'),
            'city_id' => tenant('city_id'),
            'province_id' => tenant('province_id'),
            'created_by' => auth()->user()->id,
        ]);

        ResidentInformation::create([
            'resident_id' => $resident->id,
            'place_of_birth' => strtoupper($request['place_of_birth']),
            'latitude' => $request['latitude'],
            'longitude' => $request['longitude'],
            'civil_status' => $request['civil_status'],
            'left_thumbmark' => $this->storeAndGetImgUrl(
                $request->file('left_thumbmark'),
                'resident/thumbmark/left'
            ),
            'right_thumbmark' => $this->storeAndGetImgUrl(
                $request->file('right_thumbmark'),
                'resident/thumbmark/right'
            ),
            'signature' => $this->storeAndGetImgUrl(
                $request->file('signature'),
                'resident/signature'
            ),
            'is_household' => $request['is_household'],
            'resident_type' => strtoupper($request['resident_type']),
            'citizenship' => strtoupper($request['citizenship']),
            'religion' => strtoupper($request['religion']),
            'blood_type' => strtoupper($request['blood_type']),
            'pending' => strtoupper($request['pending']),
            'organ_donor' => strtoupper($request['organ_donor']),
            'eligibility' => $request['eligibility'] ? json_encode($request['eligibility']) : null,
            'skills' => $request['skills'] ? json_encode($request['skills']) : null,
            'health_history' => $request['health_history'] ? json_encode($request['health_history']) : null,
            'government_ids' => $request['government_ids'] ? json_encode($request['government_ids']) : null,
            'barangay_positions' => $request['barangay_positions'] ? json_encode($request['barangay_positions']) : null,
            'educational_attainment' => $request['educational_attainment'] ? json_encode($request['educational_attainment']) : null,
            'work_experiences' => $request['work_experiences'] ? json_encode($request['work_experiences']) : null,
            'emergency_contact' => $request['emergency_contact'] ? json_encode($request['emergency_contact']) : null,
            'created_by' => auth()->user()->id,
        ]);


        return response()->json([
            'message' => 'Resident created successfully',
            'resident' => $resident,
        ], 201);
    }

    public function update($request, Resident $resident)
    {
        $resident->update([
            'first_name' => strtoupper($request['first_name']),
            'middle_name' => strtoupper($request['middle_name']),
            'last_name' => strtoupper($request['last_name']),
            'suffix' => strtoupper($request['suffix']),
            'gender' => $request['gender'],
            'date_of_birth' => $request['date_of_birth'],
            'photo' => $this->storeAndGetImgUrl(
                $request->file('photo'),
                'resident/photo',
                $resident->photo
            ),
            'contact_no' => $request['contact_no'],
            'email' => $request['email'],
            'house_number' => $request['house_number'],
            'address' => $this->getAddress(
                $request['purok'],
                $request['street'],
                $request['house_number']
            ),
            'barangay_purok_id' => $request['purok'],
            'barangay_street_id' => $request['street'],
            'barangay_id' => tenant('barangay_id'),
            'city_id' => tenant('city_id'),
            'province_id' => tenant('province_id'),
            'updated_by' => auth()->user()->id,
        ]);

        $resident->information->update([
            'resident_id' => $resident->id,
            'place_of_birth' => strtoupper($request['place_of_birth']),
            'latitude' => $request['latitude'],
            'longitude' => $request['longitude'],
            'civil_status' => $request['civil_status'],
            'left_thumbmark' => $this->storeAndGetImgUrl(
                $request->file('left_thumbmark'),
                'resident/thumbmark/left',
                $resident->information->left_thumbmark
            ),
            'right_thumbmark' => $this->storeAndGetImgUrl(
                $request->file('right_thumbmark'),
                'resident/thumbmark/right',
                $resident->information->right_thumbmark
            ),
            'signature' => $this->storeAndGetImgUrl(
                $request->file('signature'),
                'resident/signature',
                $resident->information->signature
            ),
            'is_household' => $request['is_household'],
            'resident_type' => strtoupper($request['resident_type']),
            'citizenship' => strtoupper($request['citizenship']),
            'religion' => strtoupper($request['religion']),
            'blood_type' => strtoupper($request['blood_type']),
            'pending' => strtoupper($request['pending']),
            'organ_donor' => strtoupper($request['organ_donor']),
            'eligibility' => $request['eligibility'] ? json_encode($request['eligibility']) : null,
            'skills' => $request['skills'] ? json_encode($request['skills']) : null,
            'health_history' => $request['health_history'] ? json_encode($request['health_history']) : null,
            'government_ids' => $request['government_ids'] ? json_encode($request['government_ids']) : null,
            'barangay_positions' => $request['barangay_positions'] ? json_encode($request['barangay_positions']) : null,
            'educational_attainment' => $request['educational_attainment'] ? json_encode($request['educational_attainment']) : null,
            'work_experiences' => $request['work_experiences'] ? json_encode($request['work_experiences']) : null,
            'emergency_contact' => $request['emergency_contact'] ? json_encode($request['emergency_contact']) : null,
            'updated_by' => auth()->user()->id,
        ]);


        return response()->json([
            'message' => 'Resident updated successfully',
            'resident' => $resident,
        ], 201);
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
        $photoPath = null;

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

    public function generateCode()
    {
        $count = Resident::where('barangay_id', tenant()->barangay_id)->withTrashed()->count();

        return 'RES-' . tenant()->barangay->psgc_code . '-' . leadingZeros($count + 1);
    }
}
