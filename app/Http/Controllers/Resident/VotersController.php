<?php

namespace App\Http\Controllers\Resident;

use App\Http\Controllers\Controller;
use App\Http\Requests\Resident\VotersRequest;
use App\Models\Resident;


class VotersController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(VotersRequest $request)
    {
        $req = $request->validated();

        $resident = Resident::find($req->id);
        if (!$resident) {
            return response()->json([
                'message' => 'Resident not found',
            ], 404);
        }

        $response = $resident->update(['is_voter' => $req->is_voter]);
        return $response;
    }
}
