<?php

namespace App\Http\Repositories\Base;

use App\Models\Activity;
use Illuminate\Support\Facades\Auth;

class ActivityRepository
{
    public function new($data)
    {
        return new Activity([
            'description' => $data['description'],
            'action' => $data['action'],
            'data' => $data['data']
                ? json_encode($data['data'])
                : null,
            'department_id' => tenant('barangay_id'),
            'created_by' => Auth::user()->id ?? 1
        ]);
    }
}
