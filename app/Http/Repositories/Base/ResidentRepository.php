<?php

namespace App\Http\Repositories\Base;

use Carbon\Carbon;
use App\FileStorage;
use App\PrimeXDrive;
use App\Models\Resident;
use App\Models\BarangayCase;
use App\Models\ResidentCase;
use App\Models\BarangayPurok;
use App\Models\BarangayStreet;
use App\Models\BarangayBlotter;
use App\Models\ResidentRelative;
use App\Models\Scopes\TenantScope;
use App\Models\ResidentInformation;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Http\Resources\BarangayDocument\ListResource;
use App\Http\Resources\Resident\RelativeListResource;
use App\Http\Resources\BarangayAttachment\ListResource as AttachmentListResource;

class ResidentRepository
{
    use FileStorage, PrimeXDrive;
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
            'is_voter' => data_get($request, 'government_ids.voters_no.no') ? 1 : 0,
            'photo' => $this->saveFileAndPhoto("resident/photo/", $request),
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

        $residentInformation = ResidentInformation::create([
            'resident_id' => $resident->id,
            'place_of_birth' => strtoupper($request['place_of_birth']),
            'latitude' => $request['latitude'],
            'longitude' => $request['longitude'],
            'civil_status' => $request['civil_status'],
            'left_thumbmark' => $this->saveFileAndPhoto("resident/thumbmark/left/", $request, 'left_thumbmark'),
            'right_thumbmark' => $this->saveFileAndPhoto("resident/thumbmark/right/", $request, 'right_thumbmark'),
            'signature' => $this->saveFileAndPhoto("resident/signature/", $request, 'signature'),
            'is_household' => $request['is_household'],
            'resident_type' => strtoupper($request['resident_type']),
            'residence_type' => $request['residence_type'],
            'citizenship' => strtoupper($request['citizenship']),
            'religion' => strtoupper($request['religion']),
            'blood_type' => strtoupper($request['blood_type']),
            'pending' => strtoupper($request['pending']),
            'organ_donor' => strtoupper($request['organ_donor']),
            'other_remarks' => $request['other_remarks'],
            'organizations' => $request['organizations'] ? $request['organizations'] : null,
            'eligibilities' => $request['eligibilities'] ? $request['eligibilities'] : null,
            'health_history' => $request['health_history'] ? $request['health_history'] : null,
            'government_ids' => $request['government_ids'] ? $request['government_ids'] : null,
            'barangay_position' => $request['barangay_position'] ? $request['barangay_position'] : null,
            'educational_attainment' => $request['educational_attainment'] ? $request['educational_attainment'] : null,
            'work_experiences' => $request['work_experiences'] ? $request['work_experiences'] : null,
            'emergency_contact' => $request['emergency_contact'] ? $request['emergency_contact'] : null,
            'created_by' => auth()->user()->id,
        ]);

        if ($request->hasFile('photo')) {
            $this->uploadPDriveFile(
                [
                    'folder' => 'resident-photos',
                    'path' => $resident->photo,
                    'name' => $resident->fullName() . '-' . Carbon::now()->format('Y-m-d_H-i-s'),
                    'size' => getFileSizeInMB($request),
                    'current_path' => null,
                    'mime_type' => $request->file('photo')->getClientMimeType(),
                ]
            );
        }

        if ($request->hasFile('signature')) {
            $this->uploadPDriveFile(
                [
                    'folder' => 'resident-photos',
                    'path' => $residentInformation->signature,
                    'name' => $resident->fullName() . '-signature-' . Carbon::now()->format('Y-m-d_H-i-s'),
                    'size' => getFileSizeInMB($request, 'signature'),
                    'current_path' => null,
                    'mime_type' => $request->file('signature')->getClientMimeType(),
                ]
            );
        }

        if ($request->hasFile('left_thumbmark')) {
            $this->uploadPDriveFile(
                [
                    'folder' => 'resident-photos',
                    'path' => $residentInformation->left_thumbmark,
                    'name' => $resident->fullName() . '-leftthumbmark-' . Carbon::now()->format('Y-m-d_H-i-s'),
                    'size' => getFileSizeInMB($request, 'left_thumbmark'),
                    'current_path' => null,
                    'mime_type' => $request->file('left_thumbmark')->getClientMimeType(),
                ]
            );
        }

        if ($request->hasFile('right_thumbmark')) {
            $this->uploadPDriveFile(
                [
                    'folder' => 'resident-photos',
                    'path' => $residentInformation->right_thumbmark,
                    'name' => $resident->fullName() . '-rightthumbmark-' . Carbon::now()->format('Y-m-d_H-i-s'),
                    'size' => getFileSizeInMB($request, 'right_thumbmark'),
                    'current_path' => null,
                    'mime_type' => $request->file('right_thumbmark')->getClientMimeType(),
                ]
            );
        }

        return response()->json([
            'message' => 'Resident created successfully',
            'resident' => $resident,
        ], 201);
    }

    public function update($request, Resident $resident)
    {
        //currentPaths
        $currentPhoto = $resident->photo;
        $currentSignature = $resident->information->signature;
        $currentLeftThumbmark = $resident->information->left_thumbmark;
        $currentRightThumbmark = $resident->information->right_thumbmark;

        $resident->update([
            'first_name' => strtoupper($request['first_name']),
            'middle_name' => strtoupper($request['middle_name']),
            'last_name' => strtoupper($request['last_name']),
            'suffix' => strtoupper($request['suffix']),
            'gender' => $request['gender'],
            'date_of_birth' => $request['date_of_birth'],
            'photo' => $this->updateFileAndPhoto($request, $resident->photo, "resident/photo/"),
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
            'is_voter' => data_get($request, 'government_ids.voters_no.no') ? 1 : 0,
            'updated_by' => auth()->user()->id,
        ]);

        $resident->information->update([
            'resident_id' => $resident->id,
            'place_of_birth' => strtoupper($request['place_of_birth']),
            'latitude' => $request['latitude'],
            'longitude' => $request['longitude'],
            'civil_status' => $request['civil_status'],
            'left_thumbmark' => $this->updateFileAndPhoto($request, $resident->information->left_thumbmark, 'resident/thumbmark/left/', 'left_thumbmark'),
            'right_thumbmark' => $this->updateFileAndPhoto($request, $resident->information->right_thumbmark, 'resident/thumbmark/right/', 'right_thumbmark'),
            'signature' => $this->updateFileAndPhoto($request, $resident->information->signature, 'resident/signature/', 'signature'),
            'is_household' => $request['is_household'],
            'resident_type' => strtoupper($request['resident_type']),
            'residence_type' => $request['residence_type'],
            'citizenship' => strtoupper($request['citizenship']),
            'religion' => strtoupper($request['religion']),
            'blood_type' => strtoupper($request['blood_type']),
            'pending' => strtoupper($request['pending']),
            'organ_donor' => strtoupper($request['organ_donor']),
            'other_remarks' => $request['other_remarks'],
            'organizations' => $request['organizations'] ? $request['organizations'] : null,
            'eligibilities' => $request['eligibilities'] ? $request['eligibilities'] : null,
            'health_history' => $request['health_history'] ? $request['health_history'] : null,
            'government_ids' => $request['government_ids'] ? $request['government_ids'] : null,
            'barangay_position' => $request['barangay_position'] ? $request['barangay_position'] : null,
            'educational_attainment' => $request['educational_attainment'] ? $request['educational_attainment'] : null,
            'work_experiences' => $request['work_experiences'] ? $request['work_experiences'] : null,
            'emergency_contact' => $request['emergency_contact'] ? $request['emergency_contact'] : null,
            'updated_by' => auth()->user()->id,
        ]);

        if ($request->hasFile('photo')) {
            $this->uploadPDriveFile(
                [
                    'folder' => 'resident-photos',
                    'path' => $resident->photo,
                    'name' => $resident->fullName() . '-' . Carbon::now()->format('Y-m-d_H-i-s'),
                    'size' => getFileSizeInMB($request),
                    'current_path' => $currentPhoto,
                    'mime_type' => $request->file('photo')->getClientMimeType(),
                ]
            );
        }

        if ($request->hasFile('signature')) {
            $this->uploadPDriveFile(
                [
                    'folder' => 'resident-photos',
                    'path' => $resident->information->signature,
                    'name' => $resident->fullName() . '-signature-' . Carbon::now()->format('Y-m-d_H-i-s'),
                    'size' => getFileSizeInMB($request, 'signature'),
                    'current_path' => $currentSignature,
                    'mime_type' => $request->file('signature')->getClientMimeType(),
                ]
            );
        }

        if ($request->hasFile('left_thumbmark')) {
            $this->uploadPDriveFile(
                [
                    'folder' => 'resident-photos',
                    'path' => $resident->information->left_thumbmark,
                    'name' => $resident->fullName() . '-leftthumbmark-' . Carbon::now()->format('Y-m-d_H-i-s'),
                    'size' => getFileSizeInMB($request, 'left_thumbmark'),
                    'current_path' => $currentLeftThumbmark,
                    'mime_type' => $request->file('left_thumbmark')->getClientMimeType(),
                ]
            );
        }

        if ($request->hasFile('right_thumbmark')) {
            $this->uploadPDriveFile(
                [
                    'folder' => 'resident-photos',
                    'path' => $resident->information->right_thumbmark,
                    'name' => $resident->fullName() . '-rightthumbmark-' . Carbon::now()->format('Y-m-d_H-i-s'),
                    'size' => getFileSizeInMB($request, 'right_thumbmark'),
                    'current_path' => $currentRightThumbmark,
                    'mime_type' => $request->file('right_thumbmark')->getClientMimeType(),
                ]
            );
        }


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

    public function generateCode()
    {
        $count = Resident::where('barangay_id', tenant()->barangay_id)->withTrashed()->count();

        return 'RES-' . tenant()->barangay->psgc_code . '-' . leadingZeros($count + 1);
    }

    public function basicInfo($id)
    {
        $resident = Resident::find($id);

        if (!$resident) {
            return response()->json([
                'message' => 'Resident not found'
            ], 404);
        }

        $residentInformationModel = new ResidentInformation();

        return response()->json([
            'id' => $resident->id,
            'code' => $resident->code,
            'created_at' => Carbon::parse($resident->created_at)->format('Y-m-d'),
            'civil_status' => $resident->information->civil_status ? $residentInformationModel->civilStatuses[$resident->information->civil_status] : 'N/A',
            'age' => $resident->age(),
            'full_name' => $resident->fullName(),
            'photo' => $resident->photo ? getDOAsset($resident->photo) : null,
            'barangay' => $resident->barangay->name,
            'city' => $resident->city->name,
            'latitude' => $resident->information->latitude,
            'longitude' => $resident->information->longitude,
            'province' => $resident->province->name,
            'gender' => $resident->genders[$resident->gender],
            'date_of_birth' => $resident->date_of_birth,
            'place_of_birth' => $resident->information->place_of_birth,
            'latest_transaction' => $resident->latestTransaction() ? $resident->latestTransaction()->created_at->diffForHumans() : 'N/A',
            'lupon_cases' => $resident->luponCases()->count(),
            'outside_records' => $resident->outsideRecords()->count(),
        ]);
    }

    public function personalInfo($id)
    {
        $resident = Resident::find($id);

        if (!$resident) {
            return response()->json([
                'message' => 'Resident not found'
            ], 404);
        }

        $residentInformationModel = new ResidentInformation();

        return response()->json([
            'id' => $resident->id,
            'code' => $resident->code,
            'full_name' => $resident->fullName(),
            'age' => $resident->age(),
            'barangay_position' => $resident->information->barangay_position ? parseData($resident->information->barangay_position)['position'] : null,
            'civil_status' => $resident->information->civil_status ? $residentInformationModel->civilStatuses[$resident->information->civil_status] : 'N/A',
            'contact_no' => $resident->contact_no,
            'latitude' => $resident->information->latitude,
            'longitude' => $resident->information->longitude,
            'current_address' => [
                'address' => $resident->address,
                'barangay' => $resident->barangay->name,
                'city' => $resident->city->name,
                'province' => $resident->province->name,
                'house_no' => $resident->house_number,
                'map' => [
                    'latitude' => $resident->information->latitude,
                    'longitude' => $resident->information->longitude
                ],
                'purok' => $resident->barangay_purok_id ? $resident->purok->name : null,
                'street' => $resident->barangay_street_id ? $resident->street->name : null,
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
                'photo' => $resident->photo ? getDOAsset($resident->photo) : null,
                'date_of_birth' => $resident->date_of_birth ? Carbon::parse($resident->date_of_birth)->format('Y-m-d') : null,
                'place_of_birth' => $resident->information->place_of_birth,
                'is_house_hold' => $resident->information->is_household ? 1 : 0,
                'civil_status' => $resident->information->civil_status,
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
                'other_remarks' => $resident->information->other_remarks,
                'sector_orgs' => $resident->information->organizations ? $resident->information->organizations : null,
            ],
            "current_address" => [
                'province' => $resident->province->name,
                'city' => $resident->city->name,
                'barangay' => $resident->barangay->name,
                'purok_sitio' => $resident->barangay_purok_id,
                'street' => $resident->barangay_street_id,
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
                    'senior_citizen_id' => $resident->information->government_ids['senior_citizen_id'] ?? null,
                ],
                'barangay' => [
                    'position' => $resident->information->barangay_position ? parseData($resident->information->barangay_position)['position'] : null,
                    'start_date' => $resident->information->barangay_position ? parseData($resident->information->barangay_position)['start_date'] ? Carbon::parse(parseData($resident->information->barangay_position)['start_date'])->format('Y-m-d') : null : null,
                    'end_date' => $resident->information->barangay_position ? parseData($resident->information->barangay_position)['end_date'] ? Carbon::parse(parseData($resident->information->barangay_position)['end_date'])->format('Y-m-d') : null : null,
                ],
            ],
            "emergency_contact" => [
                'full_name' => $resident->information->emergency_contact['name'] ?? null,
                'address' => $resident->information->emergency_contact['address'] ?? null,
                'contact_no' => $resident->information->emergency_contact['contact_no'] ?? null,
                'relationship' => $resident->information->emergency_contact['relationship'] ?? null,
            ],
            "thumbmark" => [
                'left' => $resident->information->left_thumbmark ? getDOAsset($resident->information->left_thumbmark) : null,
                'right' => $resident->information->right_thumbmark ? getDOAsset($resident->information->right_thumbmark) : null,
            ]
        ]);
    }

    public function contactInfo($id)
    {
        $resident = Resident::find($id);

        if (!$resident) {
            return response()->json([
                'message' => 'Resident not found'
            ], 404);
        }

        return response()->json([
            'id' => $resident->id,
            'full_name' => $resident->fullName(),
            'contact_no' => $resident->contact_no,
        ]);
    }

    public function emergencyContact($id)
    {
        $resident = Resident::find($id);

        if (!$resident) {
            return response()->json([
                'message' => 'Resident not found'
            ], 404);
        }

        return response()->json([
            'id' => $resident->id,
            'full_name' => $resident->fullName(),
            'emergency_contact' => $resident->information->emergency_contact,
        ]);
    }

    public function documents($id)
    {
        $resident = Resident::find($id);

        if (!$resident) {
            return response()->json([
                'message' => 'Resident not found'
            ], 404);
        }

        return ListResource::collection($resident->documents()->orderBy('created_at', 'desc')->paginate(10));
    }

    public function attachments($id)
    {
        $resident = Resident::find($id);

        if (!$resident) {
            return response()->json([
                'message' => 'Resident not found'
            ], 404);
        }

        return AttachmentListResource::collection($resident->attachments()->orderBy('created_at', 'desc')->paginate(10));
    }

    public function relatives($id)
    {
        $resident = Resident::find($id);

        if (!$resident) {
            return response()->json([
                'message' => 'Resident not found'
            ], 404);
        }

        return RelativeListResource::collection($resident->relatives()
            ->orderBy('created_at', 'desc')
            ->paginate(10));
    }

    public function storeRelatives($request, $id)
    {
        $residentRelativeModel = new ResidentRelative();

        $resident = Resident::find($id);

        if (!$resident) {
            return response()->json([
                'message' => 'Resident not found'
            ], 404);
        }

        foreach ($request['residents'] as $relative) {
            if ($id == $relative['id']) {
                continue;
            }

            if (!$resident->relatives()->where('related_resident_id', $relative['id'])->exists()) {
                $residentRelativeModel->create([
                    'resident_id' => $id,
                    'related_resident_id' => $relative['id'],
                    'relationship' => $relative['relationship'],
                    'created_by' => auth()->user()->id,
                ]);
            }

            $newRelative = Resident::find($relative['id']);

            if (!$newRelative) {
                return response()->json([
                    'message' => 'Relative resident not found'
                ], 404);
            }

            if (!$newRelative->relatives()->where('related_resident_id', $id)->exists()) {
                $residentRelativeModel->create([
                    'resident_id' => $newRelative->id,
                    'related_resident_id' => $id,
                    'relationship' => $newRelative->gender == 1 ? $residentRelativeModel->relationships[$relative['relationship']][1] : $residentRelativeModel->relationships[$relative['relationship']][2],
                    'created_by' => auth()->user()->id,
                ]);
            }
        }

        return response()->json([
            'message' => 'Relatives added successfully',
        ], 201);

    }

    public function removeRelative($id, $relativeId)
    {
        $resident = Resident::find($id);

        if (!$resident) {
            return response()->json([
                'message' => 'Resident not found'
            ], 404);
        }

        $residentRelative = ResidentRelative::where('resident_id', $id)
            ->where('related_resident_id', $relativeId)
            ->first();

        if (!$residentRelative) {
            return response()->json([
                'message' => 'Relative not found'
            ], 404);
        }

        $residentRelative->delete();

        // Also remove the reverse relationship if it exists
        ResidentRelative::where('resident_id', $relativeId)
            ->where('related_resident_id', $id)
            ->delete();

        return response()->json([
            'message' => 'Relative removed successfully'
        ], 200);
    }

    public function cases($id)
    {
        $resident = Resident::find($id);

        if (!$resident) {
            return response()->json([
                'message' => 'Resident not found'
            ], 404);
        }

        // Merge and sort
        $merged = $resident->cases();

        // Paginate manually
        $perPage = 10;
        $currentPage = request('page', 1);
        $paged = new LengthAwarePaginator(
            $merged->forPage($currentPage, $perPage),
            $merged->count(),
            $perPage,
            $currentPage
        );

        return response()->json($paged);
    }

    function identifyRecordType(array $data): string
    {
        if (isset($data['blotter_no']) || isset($data['blotter_title'])) {
            return 'blotter';
        }

        if (isset($data['case_no']) || isset($data['case_title'])) {
            return 'case';
        }

        return 'unknown';
    }

    public function confirmCase($request, $id, $caseId)
    {
        $caseType = $this->identifyRecordType($request['case']);

        if ($caseId != $request['case']['id']) {
            return response()->json([
                'message' => 'Case ID mismatch'
            ], 422);
        }

        if ($caseType === 'blotter') {
            $case = BarangayBlotter::withoutGlobalScope(TenantScope::class)->findOrFail($caseId);
        } else if ($caseType === 'case') {
            $case = BarangayCase::withoutGlobalScope(TenantScope::class)->findOrFail($caseId);
        } else {
            return response()->json([
                'message' => 'Invalid case type'
            ], 400);
        }

        $newResidentCase = ResidentCase::create([
            'resident_id' => $id,
            'barangay_case_id' => $case->id,
            'barangay_case_type' => get_class($case),
            'is_confirmed' => true,
        ]);

        return response()->json([
            'message' => 'Resident linked to case successfully',
            'resident_case' => $newResidentCase,
        ], 201);
    }

    public function mismatchCase($request, $id, $caseId)
    {
        $caseType = $this->identifyRecordType($request['case']);

        if ($caseId != $request['case']['id']) {
            return response()->json([
                'message' => 'Case ID mismatch'
            ], 422);
        }

        if ($caseType === 'blotter') {
            $case = BarangayBlotter::withoutGlobalScope(TenantScope::class)->findOrFail($caseId);
        } else if ($caseType === 'case') {
            $case = BarangayCase::withoutGlobalScope(TenantScope::class)->findOrFail($caseId);
        } else {
            return response()->json([
                'message' => 'Invalid case type'
            ], 400);
        }

        $newResidentCase = ResidentCase::create([
            'resident_id' => $id,
            'barangay_case_id' => $case->id,
            'barangay_case_type' => get_class($case),
            'is_confirmed' => false,
        ]);

        return response()->json([
            'message' => 'Resident mismatched to case successfully',
            'resident_case' => $newResidentCase,
        ], 201);
    }
}

