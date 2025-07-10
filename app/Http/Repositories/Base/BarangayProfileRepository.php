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
        BarangayProfile::first()->update([
            'city_logo' => $this->storeAndGetImgUrl(
                $request->file('city_logo'),
                'logo/city',
                BarangayProfile::first()->city_logo
            ),
            'barangay_logo' => $this->storeAndGetImgUrl(
                $request->file('barangay_logo'),
                'logo/barangay',
                BarangayProfile::first()->barangay_logo
            ),
            'contact_no' => $request['contact_number'],
            'tagline' => $request['tagline'],
            'address' => $request['address'],
            'created_by' => Auth::user()->id,
        ]);

        return response()->json([
            'message' => 'Barangay profile updated successfully',
        ]);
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
