<?php

namespace App\Http\Repositories\Base;

use Carbon\Carbon;
use App\FileStorage;
use App\PrimeXDrive;
use App\Models\BarangayVoterFile;

class BarangayVoterFileRepository
{
    use FileStorage, PrimeXDrive;

    public function store($request)
    {
        $newFile = BarangayVoterFile::create([
            'barangay_profile_id' => tenant('id'),
            'file_name' => $request['file_name'],
            'file_path' => $this->saveFileAndPhoto(
                'voters/file',
                $request,
                'file_path'
            ),
            'status' => 1,
            'created_by' => auth()->user()->id
        ]);

        if ($request->hasFile('file_path')) {
            $this->uploadPDriveFile(
                [
                    'folder' => 'voter-file',
                    'path' => $newFile->file_path,
                    'name' => $newFile->file_name . '-' . Carbon::now()->format('Y-m-d_H-i-s'),
                    'size' => getFileSizeInMB($request, 'file_path'),
                    'current_path' => null,
                    'mime_type' => $request->file('file_path')->getClientMimeType(),
                ]
            );
        }

        return response()->json([
            'message' => 'Barangay Voter File created successfully',
            'newFile' => $newFile->toArray()
        ]);
    }
}
