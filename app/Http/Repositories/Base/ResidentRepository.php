<?php

namespace App\Http\Repositories\Base;

use App\FileStorage;
use App\Models\BarangayPurok;
use App\Models\BarangayStreet;
use App\Models\Resident;
use App\Models\ResidentInformation;
use Carbon\Carbon;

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
            'eligibilities' => $request['eligibilities'] ? $request['eligibilities'] : null,
            'skills' => $request['skills'] ? $request['skills'] : null,
            'health_history' => $request['health_history'] ? $request['health_history'] : null,
            'government_ids' => $request['government_ids'] ? $request['government_ids'] : null,
            'barangay_position' => $request['barangay_position'] ? $request['barangay_position'] : null,
            'educational_attainment' => $request['educational_attainment'] ? $request['educational_attainment'] : null,
            'work_experiences' => $request['work_experiences'] ? $request['work_experiences'] : null,
            'emergency_contact' => $request['emergency_contact'] ? $request['emergency_contact'] : null,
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
            'eligibilities' => $request['eligibilities'] ? $request['eligibilities'] : null,
            'skills' => $request['skills'] ? $request['skills'] : null,
            'health_history' => $request['health_history'] ? $request['health_history'] : null,
            'government_ids' => $request['government_ids'] ? $request['government_ids'] : null,
            'barangay_position' => $request['barangay_position'] ? $request['barangay_position'] : null,
            'educational_attainment' => $request['educational_attainment'] ? $request['educational_attainment'] : null,
            'work_experiences' => $request['work_experiences'] ? $request['work_experiences'] : null,
            'emergency_contact' => $request['emergency_contact'] ? $request['emergency_contact'] : null,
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

    public function generateCode()
    {
        $count = Resident::where('barangay_id', tenant()->barangay_id)->withTrashed()->count();

        return 'RES-' . tenant()->barangay->psgc_code . '-' . leadingZeros($count + 1);
    }

    public function basicInfo($id)
    {
        $resident = Resident::find($id);
        $residentInformationModel = new ResidentInformation();

        return response()->json([
            'id' => $resident->id,
            'code' => $resident->code,
            'created_at' => Carbon::parse($resident->created_at)->format('Y-m-d'),
            'civil_status' => $resident->information->civil_status ? $residentInformationModel->civilStatuses[$resident->information->civil_status] : 'N/A',
            'age' => $resident->age(),
            'full_name' => $resident->fullName(),
            'photo' => $resident->photo ? asset('storage/' . $resident->photo) : null,
            'barangay' => $resident->barangay->name,
            'city' => $resident->city->name,
            'province' => $resident->province->name,
            'gender' => $resident->genders[$resident->gender]
        ]);
    }

    public function personalInfo($id)
    {
        $resident = Resident::find($id);
        $residentInformationModel = new ResidentInformation();

        return response()->json([
            'id' => $resident->id,
            'barangay_position' => $resident->information->barangay_position ? $resident->information->barangay_position['position'] : null,
            'civil_status' => $resident->information->civil_status ? $residentInformationModel->civilStatuses[$resident->information->civil_status] : 'N/A',
            'contact_no' => $resident->contact_no,
            'current_address' => [
                'barangay' => $resident->barangay->name,
                'city' => $resident->city->name,
                'province' => $resident->province->name,
                'house_no' => $resident->house_number,
                'map' => [
                    'latitude' => $resident->information->latitude,
                    'longitude' => $resident->information->longitude
                ],
                'purok' => $resident->barangayPurok ? $resident->barangayPurok->name : null,
                'street' => $resident->barangayStreet ? $resident->barangayStreet->name : null,
                'resident_type' => $resident->information->resident_type
            ],
            'date_of_birth' => $resident->date_of_birth ? Carbon::parse($resident->date_of_birth)->format('Y-m-d') : null,
            'educational_attainment' => $resident->information->educational_attainment,
            'email' => $resident->email,
            'emergency_contact' => $resident->information->emergency_contact,
            'first_name' => $resident->first_name,
            'gender' => $resident->genders[$resident->gender],
            'government_ids' => $resident->information->government_ids ? $resident->information->government_ids : null,
            'head_of_household' => $resident->information->is_household,
            'last_name' => $resident->last_name,
            'left_thumbmark' => $resident->information->left_thumbmark ? asset('storage/' . $resident->information->left_thumbmark) : null,
            'middle_name' => $resident->middle_name,
            'other_information' => [
                'blood_type' => $resident->information->blood_type,
                'citizenship' => $resident->information->citizenship,
                'eligibilities' => $resident->information->eligibilities,
                'other_remarks' => 'N/A',
                'place_of_birth' => $resident->information->place_of_birth,
                'precinct_no' => $resident->information->government_ids['precinct_no'] ?? null,
                'religion' => $resident->information->religion,
                'skills' => $resident->information->skills,
            ],
            'photo' => $resident->photo ? asset('storage/' . $resident->photo) : null,
            'resident_type' => $resident->information->resident_type,
            'right_thumbmark' => $resident->information->right_thumbmark ? asset('storage/' . $resident->information->right_thumbmark) : null,
            'signature' => $resident->information->signature ? asset('storage/' . $resident->information->signature) : null,
            'work_experiences' => $resident->information->work_experiences,
        ]);
    }

    public function logs($id)
    {
        $resident = Resident::find($id);

        if (!$resident) {
            return response()->json([
                'message' => 'Resident not found'
            ], 404);
        }

        $logs = $resident->activities()->orderBy('created_at', 'desc')->get();

        return response()->json($logs);
    }

    public function locations()
    {
        $residents = Resident::whereHas('information', function ($query) {
            $query->whereNotNull('latitude')
                ->whereNotNull('longitude');
        })->get();

        return response()->json($residents->map(function ($resident) {
            return [
                'id' => $resident->id,
                'name' => $resident->fullName(),
                'address' => $resident->address,
                'latitude' => $resident->information->latitude,
                'longitude' => $resident->information->longitude,
                'contact_no' => $resident->contact_no,
            ];
        }));
    }

    public function edit($id)
    {
        $resident = Resident::find($id);

        if (!$resident) {
            return response()->json([
                'message' => 'Resident not found'
            ], 404);
        }

        return response()->json([
            'id' => $resident->id,
            'resident_id' => $resident->id,
            "profile" => [
                'gender' => $resident->gender,
                'first_name' => $resident->first_name,
                'middle_name' => $resident->middle_name,
                'last_name' => $resident->last_name,
                'suffix' => $resident->suffix,
                'contact_no' => $resident->contact_no,
                'photo' => $resident->photo ? asset('storage/' . $resident->photo) : null,
                'date_of_birth' => $resident->date_of_birth ? Carbon::parse($resident->date_of_birth)->format('Y-m-d') : null,
                'place_of_birth' => $resident->information->place_of_birth,
                'is_house_hold' => $resident->information->is_household ? 1 : 0,
                'civilStatus' => $resident->information->civil_status,
            ],
            "other_information" => [
                'current_employment_status' => null,
                'email' => $resident->email,
                'precinct_no' => $resident->information->government_ids['precinct_no'] ?? null,
                'citizenship' => $resident->information->citizenship,
                'religion' => $resident->information->religion,
                'blood_type' => $resident->information->blood_type,
                'is_organ_donor' => $resident->information->organ_donor,
                'health_history' => $resident->information->health_history,
                'skills' => $resident->information->skills,
                'other_remarks' => null,
            ],
            "current_address" => [
                'province' => $resident->province->name,
                'city' => $resident->city->name,
                'barangay' => $resident->barangay->name,
                'purok_sitio' => $resident->barangay_purok_id ? $resident->purok->name : null,
                'street' => $resident->barangay_street_id ? $resident->street->name : null,
                'house_no' => $resident->house_number,
                'resident_type' => $resident->information->resident_type,
                'map' => [
                    'latitude' => $resident->information->latitude,
                    'longitude' => $resident->information->longitude
                ]
            ],
            "educational_attainment" => collect($resident->information->educational_attainment)->map(function ($education) {
                return [
                    'level' => $education['level'] ?? null,
                    'school' => $education['school'] ?? null,
                    'course' => $education['course'] ?? null,
                    'start_date' => isset($education['start_date']) ? Carbon::parse($education['start_date'])->format('Y-m-d') : null,
                    'end_date' => isset($education['end_date']) ? Carbon::parse($education['end_date'])->format('Y-m-d') : null,
                    'currently_studying' => !empty($education['currently_studying']),
                ];
            })->values(),
            "work_experience" => collect($resident->information->work_experiences)->map(function ($work) {
                return [
                    'position' => $work['position'] ?? null,
                    'company' => $work['company_name'] ?? null,
                    'start_date' => isset($work['start_date']) ? Carbon::parse($work['start_date'])->format('Y-m-d') : null,
                    'end_date' => isset($work['end_date']) ? Carbon::parse($work['end_date'])->format('Y-m-d') : null,
                    'currently_working' => !empty($work['currently_working']),
                    'type_of_employment' => $work['type_of_employment'] ?? null,
                    'job_description' => $work['job_description'] ?? null,
                ];
            })->values(),
            "government_ids" => [
                'ids' => [
                    'gsis_sss_no' => $resident->information->government_ids['gsis_sss_no']['no'] ?? null,
                    'gsis_sss_expiration' => $resident->information->government_ids['gsis_sss_no']['expiry_date'] ?? null,
                    'philhealth' => $resident->information->government_ids['philhealth_no']['no'] ?? null,
                    'philhealth_expiration' => $resident->information->government_ids['philhealth_no']['expiry_date'] ?? null,
                    'pagibig' => $resident->information->government_ids['pagibig_no']['no'] ?? null,
                    'pagibig_expiration' => $resident->information->government_ids['pagibig_no']['expiry_date'] ?? null,
                    'tin' => $resident->information->government_ids['tin_no']['no'] ?? null,
                    'tin_expiration' => $resident->information->government_ids['tin_no']['expiry_date'] ?? null,
                    'voter_no' => $resident->information->government_ids['voters_no']['no'] ?? null,
                    'voter_no_expiration' => $resident->information->government_ids['voters_no']['expiry_date'] ?? null,
                    'pwd_id' => $resident->information->government_ids['pwd_id']['no'] ?? null,
                    'pwd_id_expiration' => $resident->information->government_ids['pwd_id']['expiry_date'] ?? null,
                    'senior_citizen_id' => $resident->information->government_ids['senior_citizen_id']['no'] ?? null,
                ],
                'barangay' => [
                    'position' => $resident->information->barangay_position['position'] ?? null,
                    'start_date' => $resident->information->barangay_position['start_date'] ? Carbon::parse($resident->information->barangay_position['start_date'])->format('Y-m-d') : null,
                    'end_date' => $resident->information->barangay_position['end_date'] ? Carbon::parse($resident->information->barangay_position['end_date'])->format('Y-m-d') : null,
                ],
            ],
            "emergency_contact" => [
                'full_name' => $resident->information->emergency_contact['name'] ?? null,
                'address' => $resident->information->emergency_contact['address'] ?? null,
                'contact_no' => $resident->information->emergency_contact['contact_no'] ?? null,
                'relationship' => $resident->information->emergency_contact['relationship'] ?? null,
            ],
            "thumbmark" => [
                'left' => $resident->information->left_thumbmark ? asset('storage/' . $resident->information->left_thumbmark) : null,
                'right' => $resident->information->right_thumbmark ? asset('storage/' . $resident->information->right_thumbmark) : null,
            ]
        ]);
    }
}

