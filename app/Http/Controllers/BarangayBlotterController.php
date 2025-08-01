<?php

namespace App\Http\Controllers;

use App\Http\Resources\BarangayBlotter\ReportResource;
use Exception;
use Illuminate\Http\Request;
use App\Models\BarangayBlotter;
use App\Models\Scopes\TenantScope;
use App\Services\TxtBoxSmsService;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\BarangayBlotter\StoreRequest;
use App\Http\Requests\BarangayBlotter\UpdateRequest;
use App\Http\Resources\BarangayBlotter\ListResource;
use App\Http\Repositories\Base\BarangayBlotterRepository;

class BarangayBlotterController extends Controller
{
    private $barangayBlotterRepository;
    private $txtBoxService;
    public function __construct()
    {
        $this->barangayBlotterRepository = new BarangayBlotterRepository;
        $this->txtBoxService = new TxtBoxSmsService;
    }

    public function index(Request $request)
    {
        $filterMode = $request->query('mode', null);

        $blotters = BarangayBlotter::query()
            ->when($filterMode, function ($query) use ($filterMode) {
                $query->where('mode', $filterMode);
            })
            ->when($request->filled('search'), function ($query) use ($request) {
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

    public function archives(Request $request)
    {
        $filterMode = $request->query('mode', null);

        $blotters = BarangayBlotter::query()
            ->onlyTrashed()
            ->when($filterMode, function ($query) use ($filterMode) {
                $query->where('mode', $filterMode);
            })
            ->when($request->filled('search'), function ($query) use ($request) {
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
            ->orderBy('deleted_at', 'desc');

        return ListResource::collection($blotters->paginate(10));
    }

    public function restore($tenant, $id)
    {
        DB::beginTransaction();
        try {
            $blotter = BarangayBlotter::onlyTrashed()->find($id);

            if (!$blotter) {
                return response()->json([
                    'message' => 'Barangay blotter not found'
                ], 404);

            }

            $blotter->restore();
            DB::commit();

            return response()->json(['message' => 'Barangay blotter restored successfully']);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Failed to restore barangay blotter', 'error' => $e->getMessage()], 500);
        }
    }

    public function report(Request $request)
    {
        $query = BarangayBlotter::query()
            ->when($request->filled('date_from') && $request->filled('date_to'), function ($query) use ($request) {
                $query->whereBetween('case_filed_date', [
                    $request->date_from . ' 00:00:00',
                    $request->date_to . ' 23:59:59'
                ]);
            })
            ->orderBy('updated_at', 'desc');

        return ReportResource::collection($query->paginate(10));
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
        $blotter = BarangayBlotter::withoutGlobalScope(TenantScope::class)->find($id);

        if (!$blotter) {
            return response()->json([
                'message' => 'Barangay blotter not found'
            ], 404);
        }

        $logs = $blotter->activities()
            ->orderBy('created_at', 'desc')->get();

        return response()->json($logs);
    }

    public function approve(Request $request, $tenant, $id)
    {
        DB::beginTransaction();
        try {
            $blotter = BarangayBlotter::find($id);

            if (!$blotter) {
                return response()->json(['message' => 'Barangay blotter not found'], 404);
            }

            if ($blotter->is_approved) {
                return response()->json(['message' => 'Barangay blotter already approved'], 400);
            }
            $blotter->update([
                'is_approved' => true,
                'approved_at' => now(),
            ]);

            $this->txtBoxService->send(
                $blotter->complainant_mobile_no,
                "Good day! Your blotter report filed on {$blotter->created_at->format('F d, Y')} has been approved by the barangay. We will notify you of any updates. Thank you.",
                'primex',
                'barangay'
            );

            DB::commit();

            return response()->json(['message' => 'Barangay blotter approved successfully']);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Failed to approve barangay blotter', 'error' => $e->getMessage()], 500);
        }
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
