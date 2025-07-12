<?php

namespace App\Http\Repositories\Base;

use App\Models\Folder;

class FolderRepository
{
    public function checkIfUserHasFolderIfNoneCreate()
    {
        if (tenant()) {
            $barangayId = tenant('id');

            $hasDocumentsFolder = Folder::where('name', 'documents')
                ->whereNull('owner_id')
                ->whereNull('parent_id')
                ->where('barangay_profile_id', $barangayId)
                ->exists();

            if (!$hasDocumentsFolder) {
                $documentFolder = Folder::create([
                    'name' => 'documents',
                    'owner_id' => null,
                    'parent_id' => null,
                    'barangay_profile_id' => $barangayId,
                ]);

                $documentFolder->folders()->insert([
                    [
                        'name' => 'attachments-establishments',
                        'owner_id' => null,
                        'parent_id' => $documentFolder->id,
                        'barangay_profile_id' => $barangayId,
                    ],
                    [
                        'name' => 'attachments-residents',
                        'owner_id' => null,
                        'parent_id' => $documentFolder->id,
                        'barangay_profile_id' => $barangayId,
                    ],
                    [
                        'name' => 'invoice-attachments',
                        'owner_id' => null,
                        'parent_id' => $documentFolder->id,
                        'barangay_profile_id' => $barangayId,
                    ],
                    [
                        'name' => 'reports',
                        'owner_id' => null,
                        'parent_id' => $documentFolder->id,
                        'barangay_profile_id' => $barangayId,
                    ],
                    [
                        'name' => 'pdf-cases',
                        'owner_id' => null,
                        'parent_id' => $documentFolder->id,
                        'barangay_profile_id' => $barangayId,
                    ],
                    [
                        'name' => 'pdf-documents',
                        'owner_id' => null,
                        'parent_id' => $documentFolder->id,
                        'barangay_profile_id' => $barangayId,
                    ],
                    [
                        'name' => 'pdf-identifications',
                        'owner_id' => null,
                        'parent_id' => $documentFolder->id,
                        'barangay_profile_id' => $barangayId,
                    ],
                ]);
            }

            $hasPhotosFolder = Folder::where('name', 'photos')
                ->whereNull('owner_id')
                ->whereNull('parent_id')
                ->where('barangay_profile_id', $barangayId)
                ->exists();


            if (!$hasPhotosFolder) {
                $photosFolder = Folder::create([
                    'name' => 'photos',
                    'owner_id' => null,
                    'parent_id' => null,
                    'barangay_profile_id' => $barangayId,
                ]);

                // Create subfolders
                $photosFolder->folders()->insert([
                    [
                        'name' => 'case-borders',
                        'owner_id' => null,
                        'parent_id' => $photosFolder->id,
                        'barangay_profile_id' => $barangayId,
                    ],
                    [
                        'name' => 'account-photos',
                        'owner_id' => null,
                        'parent_id' => $photosFolder->id,
                        'barangay_profile_id' => $barangayId,
                    ],
                    [
                        'name' => 'building-owners',
                        'owner_id' => null,
                        'parent_id' => $photosFolder->id,
                        'barangay_profile_id' => $barangayId,
                    ],
                    [
                        'name' => 'document-signatures',
                        'owner_id' => null,
                        'parent_id' => $photosFolder->id,
                        'barangay_profile_id' => $barangayId,
                    ],
                    [
                        'name' => 'establishment-owners',
                        'owner_id' => null,
                        'parent_id' => $photosFolder->id,
                        'barangay_profile_id' => $barangayId,
                    ],
                    [
                        'name' => 'logo-barangay',
                        'owner_id' => null,
                        'parent_id' => $photosFolder->id,
                        'barangay_profile_id' => $barangayId,
                    ],
                    [
                        'name' => 'logo-city',
                        'owner_id' => null,
                        'parent_id' => $photosFolder->id,
                        'barangay_profile_id' => $barangayId,
                    ],
                    [
                        'name' => 'logo-kabataan',
                        'owner_id' => null,
                        'parent_id' => $photosFolder->id,
                        'barangay_profile_id' => $barangayId,
                    ],
                    [
                        'name' => 'official-photos',
                        'owner_id' => null,
                        'parent_id' => $photosFolder->id,
                        'barangay_profile_id' => $barangayId,
                    ],
                    [
                        'name' => 'official-signatures',
                        'owner_id' => null,
                        'parent_id' => $photosFolder->id,
                        'barangay_profile_id' => $barangayId,
                    ],
                    [
                        'name' => 'resident-photos',
                        'owner_id' => null,
                        'parent_id' => $photosFolder->id,
                        'barangay_profile_id' => $barangayId,
                    ],
                    [
                        'name' => 'template-borders',
                        'owner_id' => null,
                        'parent_id' => $photosFolder->id,
                        'barangay_profile_id' => $barangayId,
                    ],
                    [
                        'name' => 'template-signatures',
                        'owner_id' => null,
                        'parent_id' => $photosFolder->id,
                        'barangay_profile_id' => $barangayId,
                    ]
                ]);
            }
        }

        if (auth()->check()) {
            $hasPrivateFolder = Folder::where('name', auth()->user()->username)
                ->where('owner_id', auth()->id())
                ->whereNull('parent_id')
                ->where('barangay_profile_id', tenant('id'))
                ->exists();

            if (!$hasPrivateFolder) {
                Folder::create([
                    'name' => auth()->user()->username,
                    'owner_id' => auth()->id(),
                    'parent_id' => null,
                    'barangay_profile_id' => tenant('id'),
                ]);
            }
        }
    }

    public function store($request)
    {
        $selectedParentFolder = Folder::find($request['parent_folder']);

        if (!$selectedParentFolder) {
            return response()->json([
                'message' => 'Parent folder not found',
            ], 404);
        }

        if (!$selectedParentFolder->owner_id) {
            return response()->json([
                'message' => 'Public folders cannot have subfolders',
            ], 403);
        }

        $folder = Folder::create([
            'name' => $request['name'],
            'owner_id' => auth()->id(),
            'parent_id' => $request['parent_folder'],
            'barangay_profile_id' => tenant('id'),
        ]);

        return response()->json([
            'message' => 'Folder created successfully',
            'folder' => $folder,
        ], 201);
    }

    public function update($request, Folder $folder)
    {
        $folder->update([
            'name' => $request['name']
        ]);

        return response()->json([
            'message' => 'Folder updated successfully',
            'folder' => $folder,
        ], 200);
    }
}
