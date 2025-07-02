<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Establishment;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\Establishment\StoreRequest;
use App\Http\Requests\Establishment\UpdateRequest;
use App\Http\Repositories\Base\EstablishmentRepository;

class EstablishmentController extends Controller
{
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
            ->when($request->filled('start_date') && $request->filled('end_date'), function ($query) use ($request) {
                $query->whereBetween('created_at', [
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59'
                ]);
            })
            ->orderBy('updated_at', 'desc');

        return response()->json($query->paginate(10));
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

            $establishment->delete();

            DB::commit();
            return response()->json(['message' => 'Establishment deleted successfully'], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Error deleting establishment: ' . $e->getMessage()], 500);
        }
    }
}
