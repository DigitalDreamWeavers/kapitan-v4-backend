<?php

namespace App\Http\Controllers;

use App\FileStorage;
use App\Models\File;
use App\Models\Folder;
use App\PrimeXDrive;
use Exception;
use Illuminate\Http\Request;
use App\Rules\Folder\FolderExists;
use Illuminate\Support\Facades\DB;
use App\Http\Repositories\Base\FileRepository;

class FileController extends Controller
{
    use FileStorage, PrimeXDrive;
    private $fileRepository;

    public function __construct()
    {
        $this->fileRepository = new FileRepository;
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            // Validate the request
            $request->validate([
                'file' => ['required', 'file', 'max:10240', 'mimes:jpg,jpeg,png,pdf,doc,docx,xlsx,txt,zip,rar'], // Max 10MB
                'parent_folder' => ['required', new FolderExists], // Optional folder ID
                'name' => ['required', 'string', 'max:255'], // Optional file name
            ]);

            $response = $this->fileRepository->store($request);

            DB::commit();

            return $response;
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage(), 'errors' => $e->errors()], 422);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'An error occurred while uploading the file.' . $e->getMessage()], 500);
        }
    }

    public function destroy($tenant, $id)
    {
        DB::beginTransaction();
        try {
            $file = File::find($id);

            if (!$file) {
                return response()->json(['message' => 'File not found.'], 404);
            }

            if ($file->owner_id === null && !str_contains(strtolower(auth()->user()->role->name), 'admin')) {
                return response()->json(['message' => 'File cannot be deleted'], 400);
            }

            // Delete the file from storage
            $this->deleteFileAndPhoto($file->path);
            $this->deletePDriveFile($file->path);

            DB::commit();

            return response()->json(['message' => 'File deleted successfully.'], 200);

        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'An error occurred while deleting the file.' . $e->getMessage()], 500);
        }
    }
}
