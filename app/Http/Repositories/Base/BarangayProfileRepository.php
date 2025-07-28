<?php

namespace App\Http\Repositories\Base;

use App\FileStorage;
use App\Models\BarangayProfile;
use App\PrimeXDrive;
use Auth;

class BarangayProfileRepository
{
    use FileStorage, PrimeXDrive;
    public function update($request)
    {
        $barangayProfile = BarangayProfile::first();

        $currentCityLogo = $barangayProfile->city_logo;
        $currentBarangayLogo = $barangayProfile->barangay_logo;
        $barangayProfile->update([
            'city_logo' => $this->updateFileAndPhoto(
                $request,
                $barangayProfile->city_logo,
                'logo/city',
                'city_logo'
            ),
            'barangay_logo' => $this->updateFileAndPhoto(
                $request,
                $barangayProfile->barangay_logo,
                'logo/barangay',
                'barangay_logo'
            ),
            'contact_no' => $request['contact_number'],
            'tagline' => $request['tagline'],
            'address' => $request['address'],
            'created_by' => Auth::user()->id,
        ]);

        if ($request->hasFile('city_logo')) {
            $this->uploadPDriveFile([
                'folder' => 'logo-city',
                'path' => $barangayProfile->city_logo,
                'name' => $barangayProfile->city->name . '-' . Carbon::now()->format('Y-m-d_H-i-s'),
                'size' => getFileSizeInMB($request, 'city_logo'),
                'current_path' => $currentCityLogo,
                'mime_type' => $request->file('city_logo')->getClientMimeType(),
            ]);
        }

        if ($request->hasFile('barangay_logo')) {
            $this->uploadPDriveFile([
                'folder' => 'logo-barangay',
                'path' => $barangayProfile->barangay_logo,
                'name' => $barangayProfile->barangay->name . '-' . Carbon::now()->format('Y-m-d_H-i-s'),
                'size' => getFileSizeInMB($request, 'barangay_logo'),
                'current_path' => $currentBarangayLogo,
                'mime_type' => $request->file('barangay_logo')->getClientMimeType(),
            ]);
        }

        return response()->json([
            'message' => 'Barangay profile updated successfully',
        ]);
    }
}
