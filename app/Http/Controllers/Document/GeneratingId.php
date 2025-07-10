<?php

namespace App\Http\Controllers\Document;

use App\Http\Controllers\Controller;
use App\Models\Resident;
use Illuminate\Http\Request;

class GeneratingId extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        // $resident = Resident::find($request->id);

        $resident = Resident::with('information', 'barangay', 'city', 'province')->findOrFail($request->id);

        $pdf = \PDF::loadView('identifications.modern.index', [
            'resident' => $resident,
        ])
            ->setOption('margin-top', '0mm')
            ->setOption('margin-bottom', '0mm')
            ->setOption('margin-left', '0mm')
            ->setOption('margin-right', '0mm');

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, now()->format('Ymd') . '-resident-' . $resident->code . '.pdf');
    }
}
