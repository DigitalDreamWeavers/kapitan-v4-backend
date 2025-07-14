<?php

namespace App\Http\Controllers;

use App\Http\Resources\BarangayCaseOfficer\ListResource;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\BarangayCaseOfficer;
use App\Http\Repositories\Base\BarangayCaseOfficerRepository;

class BarangayCaseOfficerController extends Controller
{
    private $barangayCaseOfficerRepository;

    public function __construct()
    {
        $this->barangayCaseOfficerRepository = new BarangayCaseOfficerRepository;
    }

    public function index(Request $request)
    {
        $barangayCaseOfficers = BarangayCaseOfficer::query();

        $barangayCaseOfficers->when($request->filled('search'), function ($query) use ($request) {
            $query->where('name', 'like', '%' . $request->search . '%');
        });

        return ListResource::collection($barangayCaseOfficers->paginate(10));
    }

    public function show($tenant, $id)
    {
        $barangayCaseOfficer = BarangayCaseOfficer::find($id);

        if (!$barangayCaseOfficer) {
            return response()->json(['message' => 'Barangay Case Officer not found'], 404);
        }

        return response()->json($barangayCaseOfficer);
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string|max:1000',
            ]);

            $response = $this->barangayCaseOfficerRepository->store($request);

            DB::commit();

            return $response;

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage(), 'errors' => $e->errors()], 422);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Failed to create Barangay Case Officer'], 500);
        }
    }

    public function update(Request $request, $tenant, $id)
    {
        DB::beginTransaction();
        try {

            $barangayCaseOfficer = BarangayCaseOfficer::find($id);

            if (!$barangayCaseOfficer) {
                return response()->json([
                    'message' => 'Barangay Case Officer not found'
                ], 404);
            }

            $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string|max:1000',
            ]);

            $response = $this->barangayCaseOfficerRepository->update($request, $barangayCaseOfficer);

            DB::commit();

            return $response;

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage(), 'errors' => $e->errors()], 422);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Failed to create Barangay Case Officer'], 500);
        }
    }

    public function destroy($tenant, $id)
    {
        DB::beginTransaction();
        try {
            $barangayCaseOfficer = BarangayCaseOfficer::find($id);

            if (!$barangayCaseOfficer) {
                return response()->json(['message' => 'Barangay Case Officer not found'], 404);
            }

            $barangayCaseOfficer->delete();
            DB::commit();

            return response()->json(['message' => 'Barangay Case Officer deleted successfully'], 200);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Failed to delete Barangay Case Officer'], 500);
        }
    }
}
