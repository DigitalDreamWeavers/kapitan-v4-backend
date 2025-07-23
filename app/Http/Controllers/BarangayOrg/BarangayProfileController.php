<?php

namespace App\Http\Controllers\BarangayOrg;

use App\Http\Controllers\Controller;
use App\Models\BarangayProfile;
use DB;
use Illuminate\Http\Request;

class BarangayProfileController extends Controller
{
    public function search(Request $request)
    {
        $search = $request->input('search');

        // If no search input, return null immediately
        if (empty($search)) {
            return response()->json(null);
        }

        // Step 1: Get barangay IDs that match the search
        $barangayIds = DB::connection('pulitikaph')
            ->table('barangays')
            ->where('name', 'LIKE', "%{$search}%")
            ->pluck('id')
            ->toArray();

        // Step 2: If none found, return null
        if (empty($barangayIds)) {
            return response()->json(null);
        }

        // Step 3: Fetch BarangayProfiles by those IDs
        $barangayProfiles = BarangayProfile::with('barangay')
            ->whereIn('barangay_id', $barangayIds)
            ->get();

        // Step 4: Return null if no matches found
        if ($barangayProfiles->isEmpty()) {
            return response()->json(null);
        }

        // Step 5: Map and return results
        return response()->json($barangayProfiles->map(function ($profile) {
            return [
                'id' => $profile->id,
                'code' => $profile->code,
                'name' => $profile->barangay->name ?? null,
                'address' => strtoupper("{$profile->barangay->name}, {$profile->city->name}, {$profile->province->name}"),
                'barangay_logo' => getDOAsset($profile->barangay_logo),
            ];
        }));
    }

}
