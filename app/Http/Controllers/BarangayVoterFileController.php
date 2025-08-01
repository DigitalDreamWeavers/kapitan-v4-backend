<?php

namespace App\Http\Controllers;

use App\FileStorage;
use App\Http\Repositories\Base\BarangayVoterFileRepository;
use App\Http\Requests\BarangayVoterFile\StoreRequest;
use App\Http\Resources\BarangayVoterFile\ListResource;
use App\Models\BarangayVoterFile;
use App\PrimeXDrive;
use DB;
use Exception;
use Illuminate\Http\Request;

class BarangayVoterFileController extends Controller
{
    use FileStorage, PrimeXDrive;
    private $barangayVoterFileRepository;

    public function __construct()
    {
        $this->barangayVoterFileRepository = new BarangayVoterFileRepository();
    }

    public function index(Request $request)
    {
        $files = BarangayVoterFile::query();

        $files->when($request->has('status'), function ($query) use ($request) {
            $query->where('status', $request->input('status'));
        });

        $files->when($request->has('search'), function ($query) use ($request) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('file_name', 'like', "%{$search}%")
                    ->orWhere('file_path', 'like', "%{$search}%");
            });
        });

        return ListResource::collection($files->paginate(10));
    }

    public function store(StoreRequest $request)
    {
        DB::beginTransaction();
        try {
            $request->validated();

            $response = $this->barangayVoterFileRepository->store($request);

            DB::commit();

            return $response;
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Error creating Barangay Voter File: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function destroy($tenant, $id)
    {
        DB::beginTransaction();
        try {
            $file = BarangayVoterFile::find($id);

            if (!$file) {
                return response()->json(['message' => 'File not found'], 404);
            }

            $this->deleteFileAndPhoto($file->file_path);
            $this->deletePDriveFile($file->file_path);
            $file->delete();

            DB::commit();

            return response()->json(['message' => 'Barangay Voter File deleted successfully']);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Error deleting Barangay Voter File: ' . $e->getMessage()], 500);
        }
    }
}
