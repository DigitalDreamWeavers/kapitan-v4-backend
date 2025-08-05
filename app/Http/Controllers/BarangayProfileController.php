<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use App\Models\BarangayProfile;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\BarangayProfile\UpdateRequest;
use App\Http\Repositories\Base\BarangayProfileRepository;
use Illuminate\Validation\ValidationException;

class BarangayProfileController extends Controller
{
    private $barangayProfileRepository;

    public function __construct()
    {
        $this->barangayProfileRepository = new BarangayProfileRepository;
    }
    public function index()
    {
        $barangayProfiles = BarangayProfile::first();

        return response()->json($barangayProfiles);
    }

    public function update(UpdateRequest $request)
    {
        DB::beginTransaction();
        try {
            $request->validated();

            $response = $this->barangayProfileRepository->update($request);

            DB::commit();

            return $response;
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage(), 'errors' => $e->getMessage()], 422);
        }
    }

    public function updatePath(Request $request)
    {
        DB::beginTransaction();
        try {
            $request->validate([
                'path' => 'required|string|unique:barangay_profiles,path,' . tenant('id'),
            ]);

            $barangayProfile = BarangayProfile::first();

            if (!$barangayProfile) {
                return response()->json(['message' => 'Barangay profile not found'], 404);
            }

            $barangayProfile->path = mb_strtolower($request->input('path'), 'UTF-8');
            $barangayProfile->save();

            DB::commit();

            return response()->json(['message' => 'Path updated successfully', 'path' => $barangayProfile->path]);
        } catch (ValidationException $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage(), 'errors' => $e->errors()], 422);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'An error occurred while updating the path', 'error' => $e->getMessage()], 500);
        }
    }
}
