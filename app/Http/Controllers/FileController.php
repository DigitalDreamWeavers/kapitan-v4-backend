<?php

namespace App\Http\Controllers;

use App\Models\Folder;
use Illuminate\Http\Request;
use App\Rules\Folder\FolderExists;
use Illuminate\Support\Facades\DB;
use App\Http\Repositories\Base\FileRepository;

class FileController extends Controller
{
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
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'An error occurred while uploading the file.' . $e->getMessage()], 500);
        }
    }
}
