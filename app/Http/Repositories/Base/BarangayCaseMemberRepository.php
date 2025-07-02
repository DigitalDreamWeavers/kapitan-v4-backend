<?php

namespace App\Http\Repositories\Base;

use App\Models\BarangayCaseMember;

class BarangayCaseMemberRepository
{
    public function store($request)
    {
        $newBarangayCaseMember = BarangayCaseMember::create([
            'code' => $this->generateCode(),
            'name' => strtoupper($request['name']),
            'description' => $request['description'] ?? null,
            'barangay_profile_id' => tenant('id'),
            'created_by' => auth()->user()->id,
        ]);

        return response()->json([
            'message' => 'Barangay Case Member created successfully',
            'data' => $newBarangayCaseMember,
        ], 201);
    }

    public function update($request, BarangayCaseMember $barangayCaseMember)
    {
        $barangayCaseMember->update([
            'name' => strtoupper($request['name']),
            'description' => $request['description'] ?? null,
            'updated_by' => auth()->user()->id,
        ]);

        return response()->json([
            'message' => 'Barangay Case Member updated successfully',
            'data' => $barangayCaseMember,
        ], 200);
    }

    public function generateCode()
    {
        $count = tenant()->caseMembers()->withTrashed()->count();
        $psgcCode = tenant()->barangay->psgc_code;

        return 'BRGY' . $psgcCode . '-CSMMBR-' . leadingZeros($count + 1);
    }
}
