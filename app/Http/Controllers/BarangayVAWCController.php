<?php

namespace App\Http\Controllers;

use App\Http\Requests\BarangayVAWCCase\StoreRequest;
use App\Http\Requests\BarangayVAWCCase\UpdatePresidingOfficer;
use App\Http\Requests\BarangayVAWCCase\UpdateRequest;
use App\Http\Resources\BarangayVAWCCase\DocumentsResource;
use App\Http\Resources\BarangayVAWCCase\ReportResource;
use App\Models\BarangayCase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\BarangayVAWCCase\ListResource;
use App\Http\Repositories\Base\BarangayVAWCCaseRepository;

class BarangayVAWCController extends Controller
{
    private $barangayVAWCCaseRepository;

    public function __construct()
    {
        $this->barangayVAWCCaseRepository = new BarangayVAWCCaseRepository;
    }
    public function index(Request $request)
    {
        $cases = BarangayCase::query()->where('nature_of_case', 'VAWC')->when($request->filled('search'), function ($query) use ($request) {
            $search = '%' . $request->search . '%';

            $query->where(function ($q) use ($search) {
                $q->where('case_no', 'like', $search)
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

        return ListResource::collection($cases->paginate(10));
    }

    public function archives(Request $request)
    {
        $cases = BarangayCase::query()
            ->onlyTrashed()
            ->where('nature_of_case', 'VAWC')->when($request->filled('search'), function ($query) use ($request) {
                $search = '%' . $request->search . '%';

                $query->where(function ($q) use ($search) {
                    $q->where('case_no', 'like', $search)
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

        return ListResource::collection($cases->paginate(10));
    }

    public function restore($tenant, $id)
    {
        DB::beginTransaction();
        try {
            $case = BarangayCase::onlyTrashed()->where('id', $id)->where('nature_of_case', 'VAWC')->first();

            if (!$case) {
                return response()->json(['message' => 'Barangay case not found'], 404);
            }

            $case->restore();

            DB::commit();

            return response()->json(['message' => 'Barangay case restored successfully'], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to restore barangay case',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function report(Request $request)
    {
        $query = BarangayCase::query()
            ->when($request->filled('case_level'), function ($query) use ($request) {
                $query->where('case_level', $request->case_level);
            })
            ->when($request->filled('date_from') && $request->filled('date_to'), function ($query) use ($request) {
                $query->whereBetween('case_filed_date', [
                    $request->date_from . ' 00:00:00',
                    $request->date_to . ' 23:59:59'
                ]);
            })
            ->where('nature_of_case', 'VAWC')
            ->orderBy('updated_at', 'desc');

        return ReportResource::collection($query->paginate(10));
    }
    public function store(StoreRequest $request)
    {
        DB::beginTransaction();
        try {
            $request->validated();

            $response = $this->barangayVAWCCaseRepository->store($request);

            DB::commit();

            return $response;
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to create barangay case',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update(UpdateRequest $request, $tenant, $id)
    {
        DB::beginTransaction();
        try {
            $case = BarangayCase::where('id', $id)
                ->where('nature_of_case', 'VAWC')
                ->first();

            if (!$case) {
                return response()->json([
                    'message' => 'Barangay case not found'
                ], 404);
            }

            $request->validated();

            $response = $this->barangayVAWCCaseRepository->update($request, $case);

            DB::commit();

            return $response;
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to update barangay case',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show($tenant, $id)
    {
        $case = BarangayCase::where('id', $id)
            ->where('nature_of_case', 'VAWC')
            ->first();

        if (!$case) {
            return response()->json([
                'message' => 'Barangay case not found'
            ], 404);
        }


        return response()->json(
            $case,
        );
    }

    public function destroy($tenant, $id)
    {
        DB::beginTransaction();
        try {
            $case = BarangayCase::where('id', $id)
                ->where('nature_of_case', 'VAWC')
                ->first();

            if (!$case) {
                return response()->json([
                    'message' => 'Barangay case not found'
                ], 404);
            }

            $case->delete();

            DB::commit();
            return response()->json([
                'message' => 'Barangay case deleted successfully'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to delete barangay case',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function updateOfficers(UpdatePresidingOfficer $request, $tenant, $id)
    {
        DB::beginTransaction();
        try {
            $case = BarangayCase::find($id);

            if (!$case) {
                return response()->json([
                    'message' => 'Barangay case not found'
                ], 404);
            }

            $request->validated();

            $response = $this->barangayVAWCCaseRepository->updateOfficers($case, $request);

            DB::commit();

            return $response;
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to update barangay case officers',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function documents($tenant, $id)
    {
        $case = BarangayCase::where('id', $id)
            ->where('nature_of_case', 'VAWC')
            ->first();

        if (!$case) {
            return response()->json([
                'message' => 'Barangay case not found'
            ], 404);
        }

        return DocumentsResource::collection($case->caseDocuments()->paginate(10));
    }

    public function basicInfo($tenant, $id)
    {
        return $this->barangayVAWCCaseRepository->basicInfo($id);
    }

    public function caseDetails($tenant, $id)
    {
        return $this->barangayVAWCCaseRepository->caseDetails($id);
    }

    public function logs($tenant, $id)
    {
        return $this->barangayVAWCCaseRepository->logs($id);
    }

    public function edit($tenant, $id)
    {
        return $this->barangayVAWCCaseRepository->edit($id);
    }

    public function complainantContactDetails($tenant, $id)
    {
        return $this->barangayVAWCCaseRepository->complainantContactDetails($id);
    }

    public function respondentContactDetails($tenant, $id)
    {
        return $this->barangayVAWCCaseRepository->respondentContactDetails($id);
    }
}
