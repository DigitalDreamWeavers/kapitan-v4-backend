<?php

namespace App\Http\Controllers;

use App\Models\Barangay;
use Illuminate\Http\Request;

class BarangayController extends Controller
{
    public function index(Request $request)
    {
        $barangays = Barangay::query();

        if ($request->has('city_code')) {
            $barangays->where('city_code', $request->input('city_code'));
        }

        return $barangays->get();
    }
}
