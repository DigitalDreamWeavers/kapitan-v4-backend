<?php

namespace App\Http\Controllers;

use App\Http\Repositories\Base\BarangayProfileRepository;
use App\Http\Requests\BarangayProfile\UpdateRequest;
use Illuminate\Http\Request;
use App\Models\BarangayProfile;
use App\Http\Controllers\Controller;

class BarangayProfileController extends Controller
{
    private $barangayProfileRepository;

    public function __construct()
    {
        $this->barangayProfileRepository = new BarangayProfileRepository;
    }
    public function index()
    {
        $barangayProfiles = BarangayProfile::first();

        return response()->json($barangayProfiles);
    }

    public function update(UpdateRequest $request)
    {
        $request->validated();

        return $this->barangayProfileRepository->update($request);
    }
}
