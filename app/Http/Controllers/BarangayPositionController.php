<?php

namespace App\Http\Controllers;

use DB;
use Exception;
use Illuminate\Http\Request;
use App\Models\BarangayPosition;
use Illuminate\Validation\ValidationException;
use App\Http\Resources\BarangayPosition\ListResource;

class BarangayPositionController extends Controller
{
    public function index()
    {
        $positions = BarangayPosition::query();

        $positions->when(request()->filled('search'), function ($query) {
            $query->whereRaw('LOWER(name) LIKE ?', ['%' . strtolower(request()->search) . '%']);
        });

        return ListResource::collection($positions->latest()->paginate(10));
    }

    public function show($tenant, $id)
    {
        $position = BarangayPosition::find($id);

        if (!$position) {
            return response()->json(['message' => 'Barangay position not found'], 404);
        }

        return response()->json($position);
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'description' => ['nullable', 'string'],
            ]);

            $newPosition = BarangayPosition::create([
                'barangay_profile_id' => tenant('id'),
                'name' => $request->name,
                'description' => $request->description,
                'created_by' => auth()->id(),
            ]);

            DB::commit();

            return response()->json(['message' => 'Barangay position created successfully.', 'position' => $newPosition], 201);
        } catch (ValidationException $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage(), 'errors' => $e->errors()], 422);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function update(Request $request, $tenant, $id)
    {
        DB::beginTransaction();
        try {
            $position = BarangayPosition::find($id);

            if (!$position) {
                return response()->json(['message' => 'Barangay position not found'], 404);
            }

            $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'description' => ['nullable', 'string'],
            ]);

            $position->update([
                'name' => $request->name,
                'description' => $request->description,
                'updated_by' => auth()->id(),
            ]);

            DB::commit();

            return response()->json(['message' => 'Barangay position updated successfully.', 'position' => $position], 201);
        } catch (ValidationException $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage(), 'errors' => $e->errors()], 422);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function destroy($tenant, $id)
    {
        DB::beginTransaction();
        try {
            $position = BarangayPosition::find($id);

            if (!$position) {
                return response()->json(['message' => 'Barangay position not found'], 404);
            }

            $position->delete();

            DB::commit();

            return response()->json(['message' => 'Barangay position deleted successfully.'], 200);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
