<?php

namespace App\Http\Controllers;

use App\Http\Resources\BusinessType\ListResource;
use Illuminate\Http\Request;
use App\Models\BarangayPurok;
use App\Http\Repositories\Base\BarangayPurokRepository;

class BarangayPurokController extends Controller
{
    private $barangayPurokRepository;

    public function __construct()
    {
        $this->barangayPurokRepository = new BarangayPurokRepository;
    }
    public function index(Request $request)
    {
        $puroks = BarangayPurok::when(
            $request->filled('search'),
            function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%');
            }
        )->paginate(10);

        return ListResource::collection($puroks);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        return $this->barangayPurokRepository->store($request);
    }

    public function update(Request $request, $tenant, $id)
    {
        $purok = BarangayPurok::find($id);

        if (!$purok) {
            return response()->json(['message' => 'Purok not found'], 404);
        }

        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        return $this->barangayPurokRepository->update($request, $purok);
    }

    public function show($tenant, $id)
    {
        $purok = BarangayPurok::find($id);

        if (!$purok) {
            return response()->json(['message' => 'Purok not found'], 404);
        }

        return response()->json($purok);
    }

    public function destroy($tenant, $id)
    {
        $purok = BarangayPurok::find($id);

        if (!$purok) {
            return response()->json(['message' => 'Purok not found'], 404);
        }

        $purok->delete();

        return response()->json(['message' => 'Purok deleted successfully']);
    }
}
