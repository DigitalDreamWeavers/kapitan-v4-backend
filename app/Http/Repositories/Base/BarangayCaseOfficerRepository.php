<?php

namespace App\Http\Repositories\Base;

use App\Models\BarangayCaseOfficer;

class BarangayCaseOfficerRepository
{
    public function store($request)
    {
        $newBarangayCaseOfficer = BarangayCaseOfficer::create([
            'code' => $this->generateCode(),
            'name' => strtoupper($request['name']),
            'description' => $request['description'] ?? null,
            'barangay_profile_id' => tenant('id'),
            'created_by' => auth()->user()->id,
        ]);

        return response()->json([
            'message' => 'Barangay Case Officer created successfully',
            'data' => $newBarangayCaseOfficer,
        ], 201);
    }

    public function update($request, BarangayCaseOfficer $barangayCaseOfficer)
    {
        $barangayCaseOfficer->update([
            'name' => strtoupper($request['name']),
            'description' => $request['description'] ?? null,
            'updated_by' => auth()->user()->id,
        ]);

        return response()->json([
            'message' => 'Barangay Case Officer updated successfully',
            'data' => $barangayCaseOfficer,
        ], 200);
    }

    public function generateCode()
    {
        $count = tenant()->caseOfficers()->withTrashed()->count();
        $psgcCode = tenant()->barangay->psgc_code;

        return 'BRGY' . $psgcCode . '-CSFFCR-' . leadingZeros($count + 1);
    }
}
