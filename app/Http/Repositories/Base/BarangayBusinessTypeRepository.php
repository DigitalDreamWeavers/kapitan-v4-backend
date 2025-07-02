<?php

namespace App\Http\Repositories\Base;

use App\Models\BarangayBusinessType;

class BarangayBusinessTypeRepository
{
    public function store($request)
    {
        $newBarangayBusinessType = BarangayBusinessType::create([
            'code' => $this->generateCode(),
            'name' => strtoupper($request['name']),
            'barangay_profile_id' => tenant('id'),
            'created_by' => auth()->user()->id,
        ]);

        return response()->json([
            'message' => 'Barangay Business Type created successfully',
            'data' => $newBarangayBusinessType,
        ], 201);
    }

    public function update($request, BarangayBusinessType $barangayBusinessType)
    {
        $barangayBusinessType->update([
            'name' => strtoupper($request['name']),
            'updated_by' => auth()->user()->id,
        ]);

        return response()->json([
            'message' => 'Barangay Business Type updated successfully',
            'data' => $barangayBusinessType,
        ]);
    }

    public function generateCode()
    {
        $count = BarangayBusinessType::where('barangay_profile_id', tenant('id'))->withTrashed()->count();

        return 'BRGY' . tenant()->barangay->psgc_code . '-BTYPE-' . leadingZeros($count + 1);
    }
}
