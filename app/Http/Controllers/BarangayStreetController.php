<?php

namespace App\Http\Controllers;

use App\Http\Resources\Street\ListResource;
use Illuminate\Http\Request;
use App\Models\BarangayStreet;
use App\Http\Repositories\Base\BarangayStreetRepository;

class BarangayStreetController extends Controller
{
    private $barangayStreetRepository;

    public function __construct()
    {
        $this->barangayStreetRepository = new BarangayStreetRepository;
    }

    public function index(Request $request)
    {
        $streets = BarangayStreet::when(
            $request->filled('search'),
            function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%');
            }
        )->paginate(10);

        return ListResource::collection($streets);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        return $this->barangayStreetRepository->store($request);
    }

    public function update(Request $request, $tenant, $id)
    {
        $street = BarangayStreet::find($id);

        if (!$street) {
            return response()->json(['message' => 'Street not found'], 404);
        }

        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        return $this->barangayStreetRepository->update($request, $street);
    }

    public function show($tenant, $id)
    {
        $street = BarangayStreet::find($id);

        if (!$street) {
            return response()->json(['message' => 'Street not found'], 404);
        }

        return response()->json($street);
    }

    public function destroy($tenant, $id)
    {
        $street = BarangayStreet::find($id);

        if (!$street) {
            return response()->json(['message' => 'Street not found'], 404);
        }

        $street->delete();

        return response()->json(['message' => 'Street deleted successfully']);
    }
}
