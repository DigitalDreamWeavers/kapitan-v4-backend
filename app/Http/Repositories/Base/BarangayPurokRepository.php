<?php

namespace App\Http\Repositories\Base;

use App\Models\Barangay;
use App\Models\BarangayPurok;

class BarangayPurokRepository
{
    public function store($request)
    {
        $purok = BarangayPurok::create([
            'code' => self::generateCode(tenant()),
            'name' => $request->name,
            'barangay_profile_id' => tenant('id'),
        ]);

        return response()->json([
            'message' => 'Purok created successfully',
            'purok' => $purok,
        ], 201);
    }

    public function update($request, BarangayPurok $purok)
    {
        $purok->update([
            'name' => $request->name,
        ]);

        return response()->json([
            'message' => 'Purok updated successfully',
            'purok' => $purok,
        ]);
    }

    public function generateCode($barangayProfile)
    {
        $count = $barangayProfile->puroks()->withTrashed()->count();
        $psgcCode = $barangayProfile->barangay->psgc_code;

        return 'BRGY' . $psgcCode . '-PRK-' . leadingZeros($count + 1);
    }
}
