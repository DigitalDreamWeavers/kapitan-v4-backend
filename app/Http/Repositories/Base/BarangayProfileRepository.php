<?php

namespace App\Http\Repositories\Base;

use App\FileStorage;
use App\Models\BarangayProfile;
use Auth;

class BarangayProfileRepository
{
    use FileStorage;
    public function update($request)
    {
        $barangayLogoFilePath = null;
        if ($request->hasFile('barangay_logo')) {
            $photo = $request['barangay_logo'];
            $fileName = randomFileName();
            $filePath = randomFilePath('logo/barangay', $fileName);

            $barangayLogoFilePath = $this->saveFile(
                $filePath,
                $photo,
                true
            );
        }

        $cityLogoFilePath = null;
        if ($request->hasFile('city_logo')) {
            $photo = $request['city_logo'];
            $fileName = randomFileName();
            $filePath = randomFilePath('logo/city', $fileName);

            $cityLogoFilePath = $this->saveFile(
                $filePath,
                $photo,
                true
            );
        }

        BarangayProfile::first()->update([
            'city_logo' => $cityLogoFilePath,
            'barangay_logo' => $barangayLogoFilePath,
            'contact_no' => $request['contact_number'],
            'tagline' => $request['tagline'],
            'address' => $request['address'],
            'created_by' => Auth::user()->id,
        ]);

        return response()->json([
            'message' => 'Barangay profile updated successfully',
        ]);
    }
}
