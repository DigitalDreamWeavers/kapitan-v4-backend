<?php

namespace App\Http\Repositories\Base;

use App\Models\BarangayEvent;

class BarangayEventRepository
{
    public function store($request)
    {
        $newEvent = BarangayEvent::create([
            'code' => self::generateCode(tenant()),
            'name' => $request['name'],
            'description' => $request['description'],
            'location' => $request['location'],
            'start_date' => $request['start_date'],
            'end_date' => $request['end_date'],
            'barangay_profile_id' => tenant('id'),
            'created_by' => auth()->id(),
        ]);

        return response()->json([
            'message' => 'Barangay event created successfully',
            'event' => $newEvent,
        ], 201);
    }

    public function update(BarangayEvent $event, $request)
    {
        $event->update([
            'name' => $request['name'],
            'description' => $request['description'],
            'location' => $request['location'],
            'start_date' => $request['start_date'],
            'end_date' => $request['end_date'],
            'barangay_profile_id' => tenant('id'),
            'updated_by' => auth()->id(),
        ]);

        return response()->json([
            'message' => 'Barangay event updated successfully',
            'event' => $event,
        ], 201);
    }

    public function generateCode($barangay)
    {
        $count = $barangay->events()->withTrashed()->count();
        $psgcCode = $barangay->barangay->psgc_code;

        return 'BRGY' . $psgcCode . '-EVNT-' . leadingZeros($count + 1);
    }
}
