<?php

namespace App\Http\Controllers\BarangayOrg;

use DB;
use App\Models\City;
use App\Models\Barangay;
use App\Models\Province;
use Illuminate\Http\Request;
use App\Models\BarangayProfile;
use App\Http\Controllers\Controller;

class BarangayProfileController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'path' => 'required'
        ]);

        $barangayProfile = BarangayProfile::where('path', $request->input('path'))->first();

        if (!$barangayProfile) {
            return response()->json(['message' => 'Barangay profile not found'], 404);
        }

        return response()->json([
            'id' => $barangayProfile->id,
            'code' => $barangayProfile->code,
            'name' => $barangayProfile->barangay->name ?? null,
            'address' => strtoupper(
                "{$barangayProfile->barangay->name}, {$barangayProfile->city->name}, {$barangayProfile->province->name}"
            ),
            'path' => $barangayProfile->path,
            'barangay_logo' => getDOAsset($barangayProfile->barangay_logo),
        ]);
    }

    public function search(Request $request)
    {
        $request->validate([
            'city' => 'required',
            'province' => 'required',
        ]);

        // Step 1: Get IDs from pulitikaph connection
        $provinceIds = DB::connection('pulitikaph')
            ->table('provinces')
            ->where('name', 'LIKE', '%' . $request->input('province') . '%')
            ->pluck('prov_code')
            ->toArray();

        $cityIds = DB::connection('pulitikaph')
            ->table('cities')
            ->where('name', 'LIKE', '%' . $request->input('city') . '%')
            ->pluck('city_code')
            ->toArray();

        // Return early if all are empty
        if (empty($barangayIds) && empty($cityIds) && empty($provinceIds)) {
            return response()->json(null);
        }

        // Step 2: Query only if arrays are not empty
        $query = BarangayProfile::with(['barangay', 'city', 'province']);

        if (!empty($cityIds)) {
            $query->whereIn('city_id', $cityIds);
        }

        if (!empty($provinceIds)) {
            $query->whereIn('province_id', $provinceIds);
        }

        $barangayProfiles = $query->get();

        if ($barangayProfiles->isEmpty()) {
            return response()->json(null);
        }

        // Step 3: Format result
        return response()->json($barangayProfiles->map(function ($profile) {
            return [
                'id' => $profile->id,
                'code' => $profile->code,
                'name' => $profile->barangay->name ?? null,
                'address' => strtoupper(
                    "{$profile->barangay->name}, {$profile->city->name}, {$profile->province->name}"
                ),
                'path' => $profile->path,
                'barangay_logo' => getDOAsset($profile->barangay_logo),
            ];
        }));
    }

    public function provinces(Request $request)
    {
        $provinces = Province::query();

        return $provinces->get();
    }

    public function cities(Request $request)
    {
        $request->validate([
            'prov_code' => 'required',
        ]);

        $cities = City::query();

        if ($request->has('prov_code')) {
            $cities->where('prov_code', $request->input('prov_code'));
        }

        return $cities->get();
    }

    public function barangays(Request $request)
    {
        $request->validate([
            'city_code' => 'required',
        ]);

        $barangays = Barangay::query();

        if ($request->has('city_code')) {
            $barangays->where('city_code', $request->input('city_code'));
        }

        return $barangays->get();
    }

}
