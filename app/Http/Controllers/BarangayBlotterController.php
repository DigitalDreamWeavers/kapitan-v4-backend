<?php

namespace App\Http\Controllers;

use App\Http\Requests\BarangayBlotter\UpdateRequest;
use Exception;
use Illuminate\Http\Request;
use App\Models\BarangayBlotter;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\BarangayBlotter\StoreRequest;
use App\Http\Resources\BarangayBlotter\ListResource;
use App\Http\Repositories\Base\BarangayBlotterRepository;

class BarangayBlotterController extends Controller
{
    private $barangayBlotterRepository;

    public function __construct()
    {
        $this->barangayBlotterRepository = new BarangayBlotterRepository;
    }

    public function index(Request $request)
    {
        $blotters = BarangayBlotter::query()->when($request->filled('search'), function ($query) use ($request) {
            $search = '%' . $request->search . '%';

            $query->where(function ($q) use ($search) {
                $q->where('blotter_no', 'like', $search)
                    ->orWhere('complainant_first_name', 'like', $search)
                    ->orWhere('complainant_middle_name', 'like', $search)
                    ->orWhere('complainant_last_name', 'like', $search)
                    // Respondent name parts
                    ->orWhere('respondent_first_name', 'like', $search)
                    ->orWhere('respondent_middle_name', 'like', $search)
                    ->orWhere('respondent_last_name', 'like', $search);
            });
        })
            ->latest();

        return ListResource::collection($blotters->paginate(10));
    }
    public function onSite(Request $request)
    {
        $blotters = BarangayBlotter::query()->where('mode', 1)->when($request->filled('search'), function ($query) use ($request) {
            $search = '%' . $request->search . '%';

            $query->where(function ($q) use ($search) {
                $q->where('blotter_no', 'like', $search)
                    ->orWhere('complainant_first_name', 'like', $search)
                    ->orWhere('complainant_middle_name', 'like', $search)
                    ->orWhere('complainant_last_name', 'like', $search)
                    // Respondent name parts
                    ->orWhere('respondent_first_name', 'like', $search)
                    ->orWhere('respondent_middle_name', 'like', $search)
                    ->orWhere('respondent_last_name', 'like', $search);
            });
        })
            ->latest();

        return ListResource::collection($blotters->paginate(10));
    }

    public function onLine(Request $request)
    {
        $blotters = BarangayBlotter::query()->where('mode', 2)->when($request->filled('search'), function ($query) use ($request) {
            $search = '%' . $request->search . '%';

            $query->where(function ($q) use ($search) {
                $q->where('blotter_no', 'like', $search)
                    ->orWhere('complainant_first_name', 'like', $search)
                    ->orWhere('complainant_middle_name', 'like', $search)
                    ->orWhere('complainant_last_name', 'like', $search)
                    // Respondent name parts
                    ->orWhere('respondent_first_name', 'like', $search)
                    ->orWhere('respondent_middle_name', 'like', $search)
                    ->orWhere('respondent_last_name', 'like', $search);
            });
        })
            ->latest();

        return ListResource::collection($blotters->paginate(10));
    }

    public function store(StoreRequest $request)
    {
        DB::beginTransaction();
        try {

            $request->validated();

            $response = $this->barangayBlotterRepository->store($request);

            DB::commit();

            return $response;
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to create barangay blotter',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update(UpdateRequest $request, $tenant, $id)
    {
        DB::beginTransaction();
        try {
            $blotter = BarangayBlotter::find($id);

            if (!$blotter) {
                return response()->json([
                    'message' => 'Barangay blotter not found'
                ], 404);
            }

            $request->validated();

            $response = $this->barangayBlotterRepository->update($blotter, $request);

            DB::commit();

            return $response;
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to update barangay blotter',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($tenant, $id)
    {
        DB::beginTransaction();
        try {
            $blotter = BarangayBlotter::find($id);

            if (!$blotter) {
                return response()->json([
                    'message' => 'Barangay blotter not found'
                ], 404);
            }

            $blotter->delete();

            DB::commit();

            return response()->json([
                'message' => 'Barangay blotter deleted successfully'
            ]);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to delete barangay blotter',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function logs($tenant, $id)
    {
        $blotter = BarangayBlotter::find($id);

        if (!$blotter) {
            return response()->json([
                'message' => 'Barangay blotter not found'
            ], 404);
        }

        $logs = $blotter->activities()
            ->orderBy('created_at', 'desc')->get();

        return response()->json($logs);
    }

    public function basicInfo($tenant, $id)
    {
        return $this->barangayBlotterRepository->basicInfo($id);
    }

    public function blotterDetails($tenant, $id)
    {
        return $this->barangayBlotterRepository->blotterDetails($id);
    }

    public function edit($tenant, $id)
    {
        return $this->barangayBlotterRepository->edit($id);
    }

    public function complainantContactDetails($tenant, $id)
    {
        return $this->barangayBlotterRepository->complainantContactDetails($id);
    }

    public function respondentContactDetails($tenant, $id)
    {
        return $this->barangayBlotterRepository->respondentContactDetails($id);
    }
}
