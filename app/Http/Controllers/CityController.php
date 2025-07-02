<?php

namespace App\Http\Controllers;

use App\Models\City;
use Illuminate\Http\Request;

class CityController extends Controller
{
    public function index(Request $request)
    {
        $cities = City::query();

        if ($request->has('prov_code')) {
            $cities->where('prov_code', $request->input('prov_code'));
        }

        return $cities->get();
    }
}
