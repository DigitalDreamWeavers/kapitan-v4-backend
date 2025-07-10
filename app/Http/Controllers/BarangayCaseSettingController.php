<?php

namespace App\Http\Controllers;

use App\Models\BarangayCaseMember;
use App\Models\BarangayCaseOfficer;
use App\Models\BarangayOfficial;
use DB;
use App\FileStorage;
use Illuminate\Http\Request;
use App\Models\BarangayCaseSetting;
use App\Http\Requests\BarangayCaseSetting\UpdateRequest;
use App\Http\Repositories\Base\BarangayCaseSettingRepository;

class BarangayCaseSettingController extends Controller
{

    private $barangayCaseSettingRepository;

    public function __construct()
    {
        $this->barangayCaseSettingRepository = new BarangayCaseSettingRepository;
    }
    public function index()
    {
        $settings = BarangayCaseSetting::first();

        return response()->json($settings);
    }

    public function update(UpdateRequest $request)
    {
        DB::beginTransaction();
        try {
            $request->validated();

            $response = $this->barangayCaseSettingRepository->update($request);

            DB::commit();

            return $response;
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to update barangay case settings',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function updateHeaderBorder(Request $request)
    {
        DB::beginTransaction();
        try {

            $request->validate([
                'header_border' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            ]);


            $response = $this->barangayCaseSettingRepository->updateHeaderBorder($request);

            DB::commit();

            return response()->json($response);

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage(), 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
             DB::rollBack();
            return response()->json([
                'message' => 'Failed to update header border',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function officials(Request $request)
    {
        $officials = BarangayOfficial::all();

        return response()->json($officials->map(function ($official) {
            return [
                'id' => $official->id,
                'name' => $official->preffix ? $official->preffix . ' ' : '' . $official->name,
            ];
        }));
    }

    public function caseMembers(Request $request)
    {
        $caseMembers = BarangayCaseMember::all();

        return response()->json($caseMembers->map(function ($member) {
            return [
                'id' => $member->id,
                'name' => $member->name,
            ];
        }));
    }

    public function caseOfficers(Request $request)
    {
        $caseOfficers = BarangayCaseOfficer::all();

        return response()->json($caseOfficers->map(function ($officers) {
            return [
                'id' => $officers->id,
                'name' => $officers->name,
            ];
        }));
    }

}
