<?php

namespace App;

use App\Models\File;
use App\Models\Folder;
use App\Http\Repositories\Base\FolderRepository;

trait PrimeXDrive
{
    private $folderRepository;

    public function __construct()
    {
        $this->folderRepository = new FolderRepository;
    }

    private function createNonExistingPublicFolder($name, $mimeType)
    {
        $parentFolder = Folder::where('name', str_starts_with($mimeType, 'image/') ? 'photos' : 'documents')
            ->where('owner_id', null)
            ->where('parent_id', null)
            ->where('barangay_profile_id', tenant('id'))
            ->first();

        $folderToCreate = Folder::where('name', $name)
            ->where('owner_id', null)
            ->where('barangay_profile_id', tenant('id'))
            ->where('parent_id', $parentFolder->id)
            ->where('name', $name)
            ->exists();

        if (!$folderToCreate) {
            Folder::create([
                'name' => $name,
                'owner_id' => null,
                'parent_id' => $parentFolder->id,
                'barangay_profile_id' => tenant('id'),
            ]);
        }

    }

    public function uploadPDriveFile($payLoad)
    {
        // $this->folderRepository->checkIfUserHasFolderIfNoneCreate();
        $this->createNonExistingPublicFolder($payLoad['folder'], $payLoad['mime_type']);
        // Get folder
        $folder = Folder::where('name', $payLoad['folder'])
            ->where('owner_id', null)
            ->where('barangay_profile_id', tenant('id'))
            ->first();

        if (!$folder) {
            return;
        }

        if ($payLoad['current_path']) {
            $currentFile = File::where('path', $payLoad['current_path'])
                ->where('folder_id', $folder->id)
                ->where('barangay_profile_id', tenant('id'))
                ->first();

            if ($currentFile) {
                $currentFile->delete();
            }
        }

        File::create([
            'name' => $payLoad['name'],
            'path' => $payLoad['path'],
            'owner_id' => null,
            'folder_id' => $folder->id,
            'mime_type' => $payLoad['mime_type'],
            'size' => $payLoad['size'],
            'barangay_profile_id' => tenant('id'),
        ]);

        return;
    }

    public function deletePDriveFile($path)
    {
        $file = File::where('path', $path)
            ->where('barangay_profile_id', tenant('id'))
            ->first();

        if (!$file) {
            return;
        }

        $file->delete();

        return;
    }
}
