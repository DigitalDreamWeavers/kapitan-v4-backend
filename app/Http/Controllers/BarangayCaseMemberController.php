<?php

namespace App\Http\Controllers;

use App\Http\Resources\BarangayCaseMember\ListResource;
use App\Models\BarangayCaseMember;
use DB;
use Exception;
use Illuminate\Http\Request;
use App\Http\Repositories\Base\BarangayCaseMemberRepository;

class BarangayCaseMemberController extends Controller
{
    private $barangayCaseMemberRepository;

    public function __construct()
    {
        $this->barangayCaseMemberRepository = new BarangayCaseMemberRepository;
    }

    public function index(Request $request)
    {
        $barangayCaseMembers = BarangayCaseMember::query();

        $barangayCaseMembers->when($request->filled('search'), function ($query) use ($request) {
            $query->where('name', 'like', '%' . $request->search . '%');
        });

        return ListResource::collection($barangayCaseMembers->paginate(10));
    }

    public function show($tenant, $id)
    {
        $barangayCaseMember = BarangayCaseMember::find($id);

        if (!$barangayCaseMember) {
            return response()->json(['message' => 'Barangay Case Member not found'], 404);
        }

        return response()->json($barangayCaseMember);
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string|max:1000',
            ]);

            $response = $this->barangayCaseMemberRepository->store($request);

            DB::commit();

            return $response;

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage(), 'errors' => $e->errors()], 422);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Failed to create Barangay Case Member'], 500);
        }
    }

    public function update(Request $request, $tenant, $id)
    {
        DB::beginTransaction();
        try {

            $barangayCaseMember = BarangayCaseMember::find($id);

            if (!$barangayCaseMember) {
                return response()->json([
                    'message' => 'Barangay Case Member not found'
                ], 404);
            }

            $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string|max:1000',
            ]);

            $response = $this->barangayCaseMemberRepository->update($request, $barangayCaseMember);

            DB::commit();

            return $response;

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage(), 'errors' => $e->errors()], 422);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Failed to create Barangay Case Member'], 500);
        }
    }

    public function destroy($tenant, $id)
    {
        DB::beginTransaction();
        try {
            $barangayCaseMember = BarangayCaseMember::find($id);

            if (!$barangayCaseMember) {
                return response()->json(['message' => 'Barangay Case Member not found'], 404);
            }

            $barangayCaseMember->delete();
            DB::commit();

            return response()->json(['message' => 'Barangay Case Member deleted successfully'], 200);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Failed to delete Barangay Case Member'], 500);
        }
    }
}
