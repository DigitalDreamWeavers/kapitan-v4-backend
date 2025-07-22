<?php

namespace App\Http\Controllers;

use App\FileStorage;
use App\Http\Repositories\Base\BarangayOfficialRepository;
use App\Http\Repositories\Base\BarangayProfileRepository;
use App\Http\Requests\BarangayOfficial\StoreRequest;
use App\Http\Requests\BarangayOfficial\UpdateRequest;
use App\Http\Resources\BarangayOfficial\ListResource;
use App\Models\BarangayOfficial;
use App\Models\BarangayPosition;
use App\Models\BarangayProfile;
use App\PrimeXDrive;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BarangayOfficialController extends Controller
{
    use FileStorage, PrimeXDrive;
    private $barangayProfileRepository;

    public function __construct()
    {
        $this->barangayProfileRepository = new BarangayOfficialRepository();
    }

    public function index(Request $request)
    {
        $barangayProfile = BarangayProfile::first();
        $startDate = $request->get('startTerm', Carbon::now()->startOfYear()->toDateString());
        $endDate = $request->get('endTerm');

        $officials = $barangayProfile->officials()
            ->when($request->has('search'), function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%');
            })
            // ->where(
            //     'start_term',
            //     '>=',
            //     $startDate
            // )->when($endDate, function ($query) use ($endDate) {
            //     $query->where('end_term', '<=', $endDate);
            // })
            ->with(['position'])
            ->orderBy('start_term', 'desc')
            ->orderBy('order_no')
            ->paginate(10);

        return ListResource::collection($officials);
    }

    public function store(StoreRequest $request)
    {
        $request->validated();

        return $this->barangayProfileRepository->store($request);
    }

    public function update(UpdateRequest $request, $tenant, $id)
    {
        $barangayOfficial = BarangayOfficial::find($id);

        if (!$barangayOfficial) {
            return response()->json([
                'message' => 'Barangay official not found',
            ], 404);
        }

        $request->validated();

        return $this->barangayProfileRepository->update($request, $barangayOfficial);
    }

    public function show($tenant, $id)
    {
        $barangayOfficial = BarangayOfficial::with(['position'])
            ->find($id);

        if (!$barangayOfficial) {
            return response()->json([
                'message' => 'Barangay official not found',
            ], 404);
        }

        return response()->json($barangayOfficial);
    }

    public function destroy($tenant, $id)
    {
        $barangayOfficial = BarangayOfficial::find($id);

        if (!$barangayOfficial) {
            return response()->json([
                'message' => 'Barangay official not found',
            ], 404);
        }

        if ($barangayOfficial->photo) {
            $this->deletePDriveFile($barangayOfficial->photo);
            $this->deleteFileAndPhoto($barangayOfficial->photo);
        }

        if ($barangayOfficial->signature) {
            $this->deletePDriveFile($barangayOfficial->signature);
            $this->deleteFileAndPhoto($barangayOfficial->signature);
        }

        $barangayOfficial->delete();

        return response()->json([
            'message' => 'Barangay official deleted successfully',
        ]);
    }

    public function positions()
    {
        $positions = BarangayPosition::all();

        if ($positions->isEmpty()) {
            return response()->json([
                'message' => 'No positions found',
            ], 404);
        }

        return response()->json($positions);
    }
}
