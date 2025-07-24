<?php

namespace App\Http\Controllers;

use App\Http\Repositories\Base\BarangayIdentificationRepository;
use App\Http\Resources\BarangayIdentification\ListResource;
use App\Models\BarangayIdentification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BarangayIdentificationController extends Controller
{

    private $barangayIdentificationRepository;

    public function __construct()
    {
        $this->barangayIdentificationRepository = new BarangayIdentificationRepository();
    }

    public function index()
    {
        $identifications = BarangayIdentification::query()
            ->orderBy('created_at', 'desc');

        return ListResource::collection($identifications->paginate(10));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'constituent_id' => ['required', 'integer'],
                'template_id' => ['required', 'integer'],
                'constituent_type' => ['required', 'in:resident,establishment,building'],
            ]);

            $response = $this->barangayIdentificationRepository->store($request);

            DB::commit();

            return $response;
        } catch (ValidationException $e) {
            DB::rollBack();
            return response()->json(['message' => 'Validation error: ' . $e->getMessage(), 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'An error occurred while downloading the template: ' . $e->getMessage()], 500);
        }
    }

    public function download(Request $request)
    {
        DB::beginTransaction();
        try {
            $request->validate([
                'identification_id' => ['required', 'integer', 'exists:barangay_identifications,id'],
            ]);

            $response = $this->barangayIdentificationRepository->download($request);

            DB::commit();

            return $response;
        } catch (ValidationException $e) {
            DB::rollBack();
            return response()->json(['message' => 'Validation error: ' . $e->getMessage(), 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'An error occurred while downloading the template: ' . $e->getMessage()], 500);
        }
    }
}
