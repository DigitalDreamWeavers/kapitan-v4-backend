<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\FileStorage;
use App\PrimeXDrive;
use Exception;
use Illuminate\Http\Request;
use App\Models\BarangayProfile;
use App\Models\BarangayOfficial;
use App\Models\BarangayPosition;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\BarangayOfficial\StoreRequest;
use App\Http\Requests\BarangayOfficial\UpdateRequest;
use App\Http\Resources\BarangayOfficial\ListResource;
use App\Http\Repositories\Base\BarangayProfileRepository;
use App\Http\Repositories\Base\BarangayOfficialRepository;
use Illuminate\Validation\ValidationException;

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
        DB::beginTransaction();
        try {
            $request->validated();

            $response = $this->barangayProfileRepository->store($request);
            DB::commit();
            return $response;
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to add barangay official',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update(UpdateRequest $request, $tenant, $id)
    {
        DB::beginTransaction();
        try {
            $barangayOfficial = BarangayOfficial::find($id);

            if (!$barangayOfficial) {
                return response()->json([
                    'message' => 'Barangay official not found',
                ], 404);
            }

            $request->validated();

            $response = $this->barangayProfileRepository->update($request, $barangayOfficial);

            DB::commit();

            return $response;
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to update barangay official',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function arrangeOfficials(Request $request)
    {
        DB::beginTransaction();
        try {
            $request->validate([
                'officials' => 'required|array',
                'officials.*.id' => 'required|exists:barangay_officials,id',
            ]);

            $response = $this->barangayProfileRepository->arrangeOfficials($request);

            DB::commit();

            return $response;
        } catch(ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'message' => $e->getMessage(),
                'errors' => $e->errors(),
            ], 422);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to arrange barangay officials',
                'error' => $e->getMessage()
            ], 500);
        }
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
        DB::beginTransaction();
        try {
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

            DB::commit();

            return response()->json([
                'message' => 'Barangay official deleted successfully',
            ]);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Failed to delete barangay official',
            ]);
        }
    }
}
