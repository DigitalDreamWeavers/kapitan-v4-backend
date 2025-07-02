<?php

namespace App\Http\Repositories\Base;

use App\Models\BarangayStreet;

class BarangayStreetRepository
{
    public function store($request)
    {
        $street = BarangayStreet::create([
            'code' => self::generateCode(tenant()),
            'name' => $request->name,
            'barangay_profile_id' => tenant('id'),
        ]);

        return response()->json([
            'message' => 'Street created successfully',
            'street' => $street,
        ], 201);
    }

    public function update($request, BarangayStreet $street)
    {
        $street->update([
            'name' => $request->name,
        ]);

        return response()->json([
            'message' => 'Street updated successfully',
            'street' => $street,
        ]);
    }

    public function generateCode($barangay)
    {
        $count = $barangay->streets()->withTrashed()->count();
        $psgcCode = $barangay->barangay->psgc_code;

        return 'BRGY' . $psgcCode . '-STR-' . leadingZeros($count + 1);
    }
}
