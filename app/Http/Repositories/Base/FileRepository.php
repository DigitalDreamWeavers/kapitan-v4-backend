<?php

namespace App\Http\Repositories\Base;

use App\FileStorage;
use App\Models\File;
use App\Models\Folder;

class FileRepository
{
    use FileStorage;
    public function store($request)
    {
        // Get folder
        $folder = Folder::find($request['folder']);

        $uploaded = $request['file'];

        $sizeInMB = round($uploaded->getSize() / 1024 / 1024, 2);

        $newFile = null;
        // Check if folder exists
        if (!$folder) {
            $newFile = File::create([
                'name' => $request['name'],
                'path' => $this->storeAndGetImgUrl(
                    $uploaded,
                    'user/files'
                ),
                'owner_id' => auth()->id(),
                'folder_id' => null,
                'mime_type' => $uploaded->getClientMimeType(),
                'size' => $sizeInMB,
                'barangay_profile_id' => tenant('id'),
            ]);
        } else {
            if ($folder->owner_id !== null) {
                if ($folder->owner_id !== auth()->id()) {
                    return response()->json(['message' => 'You do not have permission to upload files to this folder.'], 403);
                }

                $newFile = File::create([
                    'name' => $request['name'],
                    'path' => $this->storeAndGetImgUrl(
                        $uploaded,
                        'user/files'
                    ),
                    'owner_id' => auth()->id(),
                    'folder_id' => $folder->id,
                    'mime_type' => $uploaded->getClientMimeType(),
                    'size' => $sizeInMB,
                    'barangay_profile_id' => tenant('id'),
                ]);

            } else if ($folder->owner_id === null) {
                return response()->json(['message' => 'You cannot upload files to this folder.'], 403);
            }
        }


        // Return the file path
        return response()->json(['message' => 'File uploaded successfully.', 'path' => $newFile], 201);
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
