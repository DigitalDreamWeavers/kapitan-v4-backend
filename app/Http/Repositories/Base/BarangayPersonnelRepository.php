<?php

namespace App\Http\Repositories\Base;

use Carbon\Carbon;
use App\FileStorage;
use App\PrimeXDrive;
use App\Models\BarangayPersonnel;

class BarangayPersonnelRepository
{
    use PrimeXDrive, FileStorage;
    public function store($request)
    {
        $newPersonnel = BarangayPersonnel::create([
            'code' => self::generateCode(),
            'barangay_profile_id' => tenant('id'),
            'name' => $request['name'],
            'position_id' => $request['position'],
            'contact_no' => $request['contact_no'] ?? null,
            'address' => $request['address'],
            'email' => $request['email'] ?? null,
            'gender' => $request['gender'],
            'place_of_birth' => $request['place_of_birth'] ?? null,
            'date_of_birth' => $request['date_of_birth'],
            'photo' => $this->saveFileAndPhoto('personnel/photo', $request),
            'is_active' => true,
            'created_by' => auth()->id(),
        ]);

        if ($request->hasFile('photo')) {
            $this->uploadPDriveFile([
                'folder' => 'personnel-photo',
                'path' => $newPersonnel->photo,
                'name' => $newPersonnel->name . '-' . Carbon::now()->format('Y-m-d_H-i-s'),
                'size' => getFileSizeInMB($request, 'photo'),
                'current_path' => null,
                'mime_type' => $request->file('photo')->getClientMimeType(),
            ]);
        }
        return response()->json([
            'message' => 'Barangay personnel created successfully.',
            'data' => $newPersonnel
        ], 201);
    }

    public function update(BarangayPersonnel $personnel, $request)
    {
        $currentPhoto = $personnel->photo;

        $personnel->update([
            'barangay_profile_id' => tenant('id'),
            'name' => $request['name'],
            'position_id' => $request['position'],
            'contact_no' => $request['contact_no'] ?? null,
            'address' => $request['address'],
            'email' => $request['email'] ?? null,
            'gender' => $request['gender'],
            'place_of_birth' => $request['place_of_birth'] ?? null,
            'date_of_birth' => $request['date_of_birth'],
            'photo' => $this->updateFileAndPhoto(
                $request,
                $currentPhoto,
                'personnel/photo'
            ),
            'updated_by' => auth()->id(),
        ]);

        if ($request->hasFile('photo')) {
            $this->uploadPDriveFile([
                'folder' => 'personnel-photo',
                'path' => $personnel->photo,
                'name' => $personnel->name . '-' . Carbon::now()->format('Y-m-d_H-i-s'),
                'size' => getFileSizeInMB($request, 'photo'),
                'current_path' => $currentPhoto,
                'mime_type' => $request->file('photo')->getClientMimeType(),
            ]);
        }

        return response()->json([
            'message' => 'Barangay personnel updated successfully.',
            'data' => $personnel
        ]);
    }

    public function generateCode()
    {
        $count = tenant()->personnels()->withTrashed()->count();
        $psgcCode = tenant()->barangay->psgc_code;

        return 'BRGY' . $psgcCode . '-PRSNLS-' . leadingZeros($count + 1);
    }
}
