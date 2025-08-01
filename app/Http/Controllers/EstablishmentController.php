<?php

namespace App\Http\Controllers;

use App\FileStorage;
use App\Http\Resources\Establishment\GeneratedDocsResource;
use App\Http\Resources\Establishment\ListResource;
use App\Http\Resources\Establishment\ReportResource;
use App\Models\BarangayDocument;
use App\Models\BarangayPurok;
use App\Models\BarangayStreet;
use App\PrimeXDrive;
use Illuminate\Http\Request;
use App\Models\Establishment;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\Establishment\StoreRequest;
use App\Http\Requests\Establishment\UpdateRequest;
use App\Http\Repositories\Base\EstablishmentRepository;

class EstablishmentController extends Controller
{
    use PrimeXDrive, FileStorage;
    private $establishmentRepository;

    public function __construct()
    {
        $this->establishmentRepository = new EstablishmentRepository;
    }

    public function index(Request $request)
    {
        $query = Establishment::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('address', 'like', '%' . $request->search . '%');
            })
            ->when($request->filled('startDate') && $request->filled('endDate'), function ($query) use ($request) {
                $query->whereBetween('created_at', [
                    $request->startDate . ' 00:00:00',
                    $request->endDate . ' 23:59:59'
                ]);
            })
            ->orderBy('updated_at', 'desc');

        return ListResource::collection($query->paginate(10));
    }

    public function archives(Request $request)
    {
        $query = Establishment::query()
            ->onlyTrashed()
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('address', 'like', '%' . $request->search . '%');
            })
            ->when($request->filled('startDate') && $request->filled('endDate'), function ($query) use ($request) {
                $query->whereBetween('created_at', [
                    $request->startDate . ' 00:00:00',
                    $request->endDate . ' 23:59:59'
                ]);
            })
            ->orderBy('deleted_at', 'desc');

        return ListResource::collection($query->paginate(10));
    }

    public function restore($tenant, $id)
    {
        DB::beginTransaction();
        try {
            $establishment = Establishment::onlyTrashed()->find($id);

            if (!$establishment) {
                return response()->json(['message' => 'Establishment not found'], 404);
            }

            $establishment->restore();

            DB::commit();
            return response()->json(['message' => 'Establishment restored successfully'], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Error restoring establishment: ' . $e->getMessage()], 500);
        }
    }

    public function report(Request $request)
    {
        $query = Establishment::query()
            ->when($request->filled('purok'), function ($query) use ($request) {
                $query->where('barangay_purok_id', $request->purok);
            })
            ->when($request->filled('street'), function ($query) use ($request) {
                $query->where('barangay_street_id', $request->street);
            })
            ->when($request->filled('date_from') && $request->filled('date_to'), function ($query) use ($request) {
                $query->whereBetween('created_at', [
                    $request->date_from . ' 00:00:00',
                    $request->date_to . ' 23:59:59'
                ]);
            })
            ->with(['barangay', 'city', 'province'])
            ->orderBy('updated_at', 'desc');

        return ReportResource::collection($query->paginate(10));
    }

    public function generatedDocs(Request $request)
    {
        $documents = BarangayDocument::query()
            ->where('constituent_type_id', 3)
            ->orderBy('created_at', 'desc');

        return GeneratedDocsResource::collection($documents->paginate(10));
    }

    public function store(StoreRequest $request)
    {
        DB::beginTransaction();
        try {
            $request->validated();

            $response = $this->establishmentRepository->store($request);

            DB::commit();

            return $response;
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Error storing establishment: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function update(UpdateRequest $request, $tenant, $id)
    {
        DB::beginTransaction();
        try {
            $establishment = Establishment::find($id);

            if (!$establishment) {
                return response()->json(['message' => 'Establishment not found'], 404);
            }

            $request->validated();

            $response = $this->establishmentRepository->update($request, $establishment);

            DB::commit();

            return $response;
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Error updating establishment: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function show($tenant, $id)
    {
        $establishment = Establishment::find($id);

        if (!$establishment) {
            return response()->json(['message' => 'Establishment not found'], 404);
        }

        return response()->json($establishment);
    }

    public function destroy($tenant, $id)
    {
        DB::beginTransaction();
        try {
            $establishment = Establishment::find($id);

            if (!$establishment) {
                return response()->json(['message' => 'Establishment not found'], 404);
            }

            $this->deleteFileAndPhoto($establishment->owner_photo);
            $this->deletePDriveFile($establishment->owner_photo);

            $establishment->delete();

            DB::commit();
            return response()->json(['message' => 'Establishment deleted successfully'], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Error deleting establishment: ' . $e->getMessage()], 500);
        }
    }

    public function edit($tenant, $id)
    {
        return $this->establishmentRepository->edit($id);
    }

    public function basicInfo($tenant, $id)
    {
        return $this->establishmentRepository->basicInfo($id);
    }

    public function businessInfo($tenant, $id)
    {
        return $this->establishmentRepository->businessInfo($id);
    }

    public function logs($tenant, $id)
    {
        $establishment = Establishment::find($id);

        if (!$establishment) {
            return response()->json(['message' => 'Establishment not found'], 404);
        }

        $logs = $establishment->activities()->orderBy('created_at', 'desc')->get();

        return response()->json($logs);
    }

    public function establishmentContactDetails($tenant, $id)
    {
        return $this->establishmentRepository->establishmentContactDetails($id);
    }

    public function ownerContactInfo($tenant, $id)
    {
        return $this->establishmentRepository->ownerContactInfo($id);
    }

    public function documents($tenant, $id)
    {
        return $this->establishmentRepository->documents($id);
    }

    public function attachments($tenant, $id)
    {
        return $this->establishmentRepository->attachments($id);
    }
}
