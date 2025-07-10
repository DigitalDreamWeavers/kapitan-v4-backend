<?php

namespace App\Http\Repositories\Base;

use App\FileStorage;
use App\Models\Barangay;
use App\Models\BarangayProfile;
use App\Models\BarangayOfficial;
use Illuminate\Support\Facades\Auth;

class BarangayOfficialRepository
{
    use FileStorage;

    public function store($request)
    {
        $barangayProfile = BarangayProfile::first();

        $official = $barangayProfile->officials()->orderBy('order_no', 'desc')->first();
        $orderNo = 1;

        if ($official)
            $orderNo = $official->order_no + 1;

        $photoFilePath = null;
        if ($request->hasFile('photo')) {
            $photo = $request['photo'];
            $fileName = randomFileName();
            $filePath = randomFilePath('official/photo', $fileName);

            $photoFilePath = $this->saveFile(
                $filePath,
                $photo,
                true
            );
        }

        $signatureFilePath = null;
        if ($request->hasFile('signature')) {
            $signature = $request['signature'];
            $fileName = randomFileName();
            $filePath = randomFilePath('official/signature', $fileName);

            $signatureFilePath = $this->saveFile(
                $filePath,
                $signature,
                true
            );
        }

        $newBarangayOfficial = BarangayOfficial::create([
            'code' => self::generateCode($barangayProfile),
            'position_id' => $request['position'],
            'order_no' => $orderNo,
            'name' => $request['name'],
            'prefix' => $request['prefix'],
            'barangay_profile_id' => $barangayProfile->id,
            'committees' => $request['committees'] ? count($request['committees'])
                ? implode('~', $request['committees'])
                : null : null,
            'show_certificate' => $request['show_certificate'],
            'show_certificate_photo' => $request['show_certificate_photo'],
            'show_certificate_position' => $request['show_certificate_position'],
            'show_certificate_committees' => $request['show_certificate_committees'],
            'start_term' => $request['start_term'],
            'end_term' => $request['end_term'],
            'photo' => $photoFilePath,
            'signature' => $signatureFilePath,
            'created_by' => Auth::user()->id
        ]);

        return response()->json([
            'message' => 'Barangay official created successfully',
            'data' => $newBarangayOfficial->load(['position']),
        ]);
    }

    public function update($request, BarangayOfficial $barangayOfficial)
    {
        $barangayOfficial->update([
            'position_id' => $request['position'],
            'name' => $request['name'],
            'prefix' => $request['prefix'],
            'committees' => $request['committees'] ? count($request['committees'])
                ? implode('~', $request['committees'])
                : null : null,
            'show_certificate' => $request['show_certificate'],
            'show_certificate_photo' => $request['show_certificate_photo'],
            'show_certificate_position' => $request['show_certificate_position'],
            'show_certificate_committees' => $request['show_certificate_committees'],
            'start_term' => $request['start_term'],
            'end_term' => $request['end_term'],
            'photo' => $this->storeAndGetImgUrl(
                $request->file('photo'),
                'official/photo',
                $barangayOfficial->photo
            ),
            'signature' => $this->storeAndGetImgUrl(
                $request->file('signature'),
                'official/signature',
                $barangayOfficial->signature
            ),
            'updated_by' => Auth::user()->id
        ]);

        return response()->json([
            'message' => 'Barangay official updated successfully',
            'data' => $barangayOfficial->load(['position']),
        ]);
    }

    public function generateCode($barangay)
    {
        $count = $barangay->officials->count();
        $psgcCode = $barangay->barangay->psgc_code;

        return 'BRGY' . $psgcCode . '-OFF-' . leadingZeros($count + 1);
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
