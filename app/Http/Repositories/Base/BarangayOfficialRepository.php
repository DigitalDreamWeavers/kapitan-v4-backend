<?php

namespace App\Http\Repositories\Base;

use App\FileStorage;
use App\Models\BarangayCaseSetting;
use App\Models\BarangayProfile;
use App\Models\BarangayOfficial;
use App\PrimeXDrive;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class BarangayOfficialRepository
{
    use FileStorage, PrimeXDrive;

    public function store($request)
    {
        $barangayProfile = BarangayProfile::first();

        $official = $barangayProfile
            ->officials()
            ->where('start_term', $request['start_term'])
            ->where('end_term', $request['end_term'])
            ->orderBy('order_no', 'desc')
            ->first();

        $orderNo = 1;

        if ($official)
            $orderNo = $official->order_no + 1;

        $newBarangayOfficial = BarangayOfficial::create([
            'code' => self::generateCode($barangayProfile),
            'position_id' => $request['position'],
            'order_no' => $orderNo,
            'name' => strtoupper($request['name']),
            'prefix' => strtoupper($request['prefix']),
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
            'photo' => $this->saveFileAndPhoto('official/photo', $request),
            'signature' => $this->saveFileAndPhoto(
                'official/signature',
                $request,
                'signature'
            ),
            'created_by' => Auth::user()->id
        ]);

        if ($request['position'] === 1 || $request['position'] === '1') {
            $fullName = strtoupper(
                ($newBarangayOfficial->prefix ? $newBarangayOfficial->prefix . ' ' : '') . $newBarangayOfficial->name
            );

            BarangayCaseSetting::first()->update([
                'punong_barangay_name' => $fullName,
            ]);
        }

        if ($request['position'] === 3 || $request['position'] === '3') {
            $fullName = strtoupper(
                ($newBarangayOfficial->prefix ? $newBarangayOfficial->prefix . ' ' : '') . $newBarangayOfficial->name
            );

            BarangayCaseSetting::first()->update([
                'barangay_secretary_name' => $fullName,
            ]);
        }

        if ($request->hasFile('photo')) {
            $this->uploadPDriveFile(
                [
                    'folder' => 'official-photos',
                    'path' => $newBarangayOfficial->photo,
                    'name' => $newBarangayOfficial->name . '-' . Carbon::now()->format('Y-m-d_H-i-s'),
                    'size' => getFileSizeInMB($request),
                    'current_path' => null,
                    'mime_type' => $request->file('photo')->getClientMimeType(),
                ]
            );
        }

        if ($request->hasFile('signature')) {
            $this->uploadPDriveFile(
                [
                    'folder' => 'official-signatures',
                    'path' => $newBarangayOfficial->signature,
                    'name' => $newBarangayOfficial->name . '-' . Carbon::now()->format('Y-m-d_H-i-s'),
                    'size' => getFileSizeInMB($request, 'signature'),
                    'current_path' => null,
                    'mime_type' => $request->file('signature')->getClientMimeType(),
                ]
            );
        }

        return response()->json([
            'message' => 'Barangay official created successfully',
            'data' => $newBarangayOfficial->load(['position']),
        ]);
    }

    public function update($request, BarangayOfficial $barangayOfficial)
    {
        // get official current photo and signature
        $currentPhoto = $barangayOfficial->photo;
        $currentSignature = $barangayOfficial->signature;

        $barangayOfficial->update([
            'position_id' => $request['position'],
            'name' => strtoupper($request['name']),
            'prefix' => strtolower($request['prefix']),
            'committees' => $request['committees'] ? count($request['committees'])
                ? implode('~', $request['committees'])
                : null : null,
            'show_certificate' => $request['show_certificate'],
            'show_certificate_photo' => $request['show_certificate_photo'],
            'show_certificate_position' => $request['show_certificate_position'],
            'show_certificate_committees' => $request['show_certificate_committees'],
            'start_term' => $request['start_term'],
            'end_term' => $request['end_term'],
            'photo' => $this->updateFileAndPhoto(
                $request,
                $barangayOfficial->photo,
                'official/photo',

            ),
            'signature' => $this->updateFileAndPhoto(
                $request,
                $barangayOfficial->signature,
                'official/signature',
                'signature'
            ),
            'updated_by' => Auth::user()->id
        ]);

        if ($request->hasFile('photo')) {
            $this->uploadPDriveFile(
                [
                    'folder' => 'official-photos',
                    'path' => $barangayOfficial->photo,
                    'name' => $barangayOfficial->name . '-' . Carbon::now()->format('Y-m-d_H-i-s'),
                    'size' => getFileSizeInMB($request),
                    'current_path' => $currentPhoto,
                    'mime_type' => $request->file('photo')->getClientMimeType(),
                ]
            );
        }

        if ($request->hasFile('signature')) {
            $this->uploadPDriveFile(
                [
                    'folder' => 'official-signatures',
                    'path' => $barangayOfficial->signature,
                    'name' => $barangayOfficial->name . '-' . Carbon::now()->format('Y-m-d_H-i-s'),
                    'size' => getFileSizeInMB($request, 'signature'),
                    'current_path' => $currentSignature,
                    'mime_type' => $request->file('signature')->getClientMimeType(),
                ]
            );
        }

        if ($request['position'] === 1 || $request['position'] === '1') {
            $fullName = strtoupper(
                ($barangayOfficial->prefix ? $barangayOfficial->prefix . ' ' : '') . $barangayOfficial->name
            );

            BarangayCaseSetting::first()->update([
                'punong_barangay_name' => $fullName,
            ]);
        }

        if ($request['position'] === 3 || $request['position'] === '3') {
            $fullName = strtoupper(
                ($barangayOfficial->prefix ? $barangayOfficial->prefix . ' ' : '') . $barangayOfficial->name
            );

            BarangayCaseSetting::first()->update([
                'barangay_secretary_name' => $fullName,
            ]);
        }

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

    public function arrangeOfficials($request)
    {
        $officials = $request->get('officials', []);

        foreach ($officials as $index => $official) {
            $barangayOfficial = tenant()->currentOfficials()->findOrFail($official['id']);
            if ($barangayOfficial) {
                $barangayOfficial->order_no = $index + 1;
                $barangayOfficial->save();
            }
        }

        return response()->json([
            'message' => 'Barangay officials arranged successfully',
        ]);
    }
}
