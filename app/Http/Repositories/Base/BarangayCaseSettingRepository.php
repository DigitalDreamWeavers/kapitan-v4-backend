<?php

namespace App\Http\Repositories\Base;

use App\FileStorage;
use App\Models\BarangayCaseSetting;

class BarangayCaseSettingRepository
{
    use FileStorage;
    public function update($request)
    {
        $setting = BarangayCaseSetting::first();

        $setting->update([
            'case_prefix' => strtoupper($request['case_prefix']),
            'punong_barangay_name' => $request['punong_barangay_name'] ? strtoupper($request['punong_barangay_name']) : null,
            'punong_barangay_position' => $request['punong_barangay_position'] ? strtoupper($request['punong_barangay_position']) : null,
            'barangay_secretary_name' => $request['barangay_secretary_name'] ? strtoupper($request['barangay_secretary_name']) : null,
            'barangay_secretary_position' => $request['barangay_secretary_position'] ? strtoupper($request['barangay_secretary_position']) : null,
            'lupon_chairman_name' => $request['lupon_chairman_name'] ? strtoupper($request['lupon_chairman_name']) : null,
            'lupon_chairman_position' => $request['lupon_chairman_position'] ? strtoupper($request['lupon_chairman_position']) : null,
            'lupon_secretary_name' => $request['lupon_secretary_name'] ? strtoupper($request['lupon_secretary_name']) : null,
            'lupon_secretary_position' => $request['lupon_secretary_position'] ? strtoupper($request['lupon_secretary_position']) : null,
            'pangkat_chairman_name' => $request['pangkat_chairman_name'] ? strtoupper($request['pangkat_chairman_name']) : null,
            'pangkat_chairman_position' => $request['pangkat_chairman_position'] ? strtoupper($request['pangkat_chairman_position']) : null,
            'pangkat_secretary_name' => $request['pangkat_secretary_name'] ? strtoupper($request['pangkat_secretary_name']) : null,
            'pangkat_secretary_position' => $request['pangkat_secretary_position'] ? strtoupper($request['pangkat_secretary_position']) : null,
            'pangkat_member_name' => $request['pangkat_member_name'] ? strtoupper($request['pangkat_member_name']) : null,
            'pangkat_member_position' => $request['pangkat_member_position'] ? strtoupper($request['pangkat_member_position']) : null,
            'warrant_officer_name' => $request['warrant_officer_name'] ? strtoupper($request['warrant_officer_name']) : null,
            'warrant_officer_position' => $request['warrant_officer_position'] ? strtoupper($request['warrant_officer_position']) : null,
            'mediator_documents' => $request['mediator_documents'] ? json_encode($request['mediator_documents']) : null,
            'conciliator_documents' => $request['conciliator_documents'] ? json_encode($request['conciliator_documents']) : null,
            'cba_documents' => $request['cba_documents'] ? json_encode($request['cba_documents']) : null,
            'report_documents' => $request['report_documents'] ? json_encode($request['report_documents']) : null,
            'updated_by' => auth()->user()->id
        ]);

        return response()->json([
            'message' => 'Barangay case settings updated successfully',
            'setting' => $setting
        ]);
    }

    public function updateHeaderBorder($request)
    {
        $setting = BarangayCaseSetting::first();

        $setting->update([
            'header_border' => $this->storeAndGetImgUrl(
                $request['header_border'],
                'case/border',
                $setting->header_border
            ),
        ]);

        return response()->json([
            'message' => 'Barangay case header border updated successfully',
            'setting' => $setting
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
