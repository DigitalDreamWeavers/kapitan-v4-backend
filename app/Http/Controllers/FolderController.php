<?php

namespace App\Http\Controllers;

use App\Models\File;
use App\Models\Folder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Repositories\Base\FolderRepository;

class FolderController extends Controller
{
    private $folderRepository;

    public function __construct()
    {
        $this->folderRepository = new FolderRepository;
    }
    public function index()
    {
        $userId = auth()->id();

        $personalRoot = Folder::whereNull('parent_id')
            ->where('owner_id', $userId)
            ->first();

        $photosRoot = str_contains(strtolower(auth()->user()->role->name), 'admin') ?
            Folder::whereNull('parent_id')
                ->whereNull('owner_id')
                ->where('name', 'photos')
                ->first() : null;

        $documentsRoot = str_contains(strtolower(auth()->user()->role->name), 'admin') ? Folder::whereNull('parent_id')
            ->whereNull('owner_id')
            ->where('name', 'documents')
            ->first() : null;

        $files = File::where('owner_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'personal_root' => $personalRoot,
            'photos_root' => $photosRoot,
            'documents_root' => $documentsRoot,
            'files' => $files->map(function ($file) {
                return [
                    "id" => $file->id,
                    "name" => $file->name,
                    "owner_id" => $file->owner_id,
                    "folder_id" => $file->folder_id,
                    "mime_type" => $file->mime_type,
                    "size" => $file->size,
                    "path" => getDOAsset($file->path),
                    "barangay_profile_id" => $file->barangay_profile_id,
                    "created_at" => $file->created_at->diffForHumans(),
                    "updated_at" => $file->updated_at->diffForHumans(),
                ];
            }),
        ]);
    }

    public function show($tenant, $id)
    {
        $folder = Folder::find($id);

        if (!$folder) {
            return response()->json(['message' => 'Folder not found'], 404);
        }

        if ($folder->owner_id === null && !str_contains(strtolower(auth()->user()->role->name), 'admin')) {
            return response()->json(['message' => 'You dont have the permission to open this folder'], 403);
        }

        return response()->json($folder->load(['files', 'parent', 'folders']));
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'parent_folder' => 'required|exists:folders,id',
            ]);

            $response = $this->folderRepository->store($request);

            DB::commit();

            return $response;

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage(), 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'An error occurred while creating the folder.'], 500);
        }
    }

    public function update(Request $request, $tenant, $id)
    {
        DB::beginTransaction();
        try {
            $folder = Folder::find($id);

            if (!$folder) {
                return response()->json(['message' => 'Folder not found'], 404);
            }

            $request->validate([
                'name' => 'required|string|max:255',
            ]);

            $response = $this->folderRepository->update($request, $folder);

            DB::commit();

            return $response;
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'An error occurred while updating the folder.'], 500);
        }
    }

    public function destroy($tenant, $id)
    {
        DB::beginTransaction();
        try {
            $folder = Folder::find($id);

            if (!$folder) {
                return response()->json(['message' => 'Folder not found'], 404);
            }

            if ($folder->owner_id === null) {
                return response()->json(['message' => 'Folder cannot be deleted'], 400);
            }

            $this->deleteFolderRecursively($folder);
            DB::commit();
            return response()->json(['message' => 'Folder deleted successfully']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'An error occurred while deleting the folder.'], 500);
        }
    }

    private function deleteFolderRecursively(Folder $folder)
    {
        // Delete all files in the folder
        $folder->files()->each(function ($file) {
            // Optional: Storage::delete($file->path);
            $file->delete();
        });

        // Recurse into subfolders
        $folder->folders()->each(function ($subfolder) {
            $this->deleteFolderRecursively($subfolder);
        });

        // Finally, delete the folder itself
        $folder->delete();
    }

}
