<?php

namespace App\Http\Controllers\Resident;

use App\Models\Resident;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\Resident\VotersRequest;


class VotersController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(VotersRequest $request)
    {
        DB::beginTransaction();
        try {
            $req = $request->validated();

            $resident = Resident::find($req['id']);
            if (!$resident) {
                return response()->json([
                    'message' => 'Resident not found',
                ], 404);
            }

            if ($resident->is_voter) {
                return response()->json([
                    'message' => 'Resident is already a voter',
                ], 400);
            }

            $response = $resident->update(['is_voter' => 1]);

            DB::commit();

            return $response;
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Error occurred while marking resident as voter: ' . $e->getMessage(),
            ], 500);
        }
    }
}
