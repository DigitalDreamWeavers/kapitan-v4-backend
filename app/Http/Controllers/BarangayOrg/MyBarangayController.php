<?php

namespace App\Http\Controllers\BarangayOrg;

use App\Http\Controllers\Controller;
use App\Models\BarangayContent;
use App\Models\BarangayOfficial;
use App\Models\BarangayPurok;
use App\Models\BarangayStreet;
use App\Models\BarangayTemplate;
use Illuminate\Http\Request;

class MyBarangayController extends Controller
{
    public function index()
    {
        return response()->json([
            'code' => tenant('code'),
            'province' => tenant('province'),
            'city' => tenant()->city,
            'barangay' => tenant()->barangay,
            'barangay_logo' => getDOAsset(tenant('barangay_logo')),
            'city_logo' => getDOAsset(tenant('city_logo')),
            'tagline' => tenant('tagline'),
            'total_residents' => tenant()->residents()->count(),
        ]);
    }

    public function getPuroks()
    {
        $puroks = BarangayPurok::all();

        return response()->json($puroks->map(function ($purok) {
            return [
                'id' => $purok->id,
                'name' => $purok->name,
            ];
        }));
    }

    public function getStreets()
    {
        $streets = BarangayStreet::all();

        return response()->json($streets->map(function ($street) {
            return [
                'id' => $street->id,
                'name' => $street->name,
            ];
        }));
    }

    public function officials()
    {
        $officials = tenant()->officials()->get();

        return response()->json($officials->map(function ($official) {
            return [
                'id' => $official->id,
                'photo' => getDOAsset($official->photo),
                'name' => ($official->prefix ? $official->prefix . ' ' : '') . $official->name,
                'position' => $official->position ? $official->position->name : null,
                'term' => "{$official->start_term} - {$official->end_term}",
            ];
        }));
    }

    public function getDocumentTemplates(Request $request)
    {
        $docTemplates = BarangayTemplate::where('constituent_type_id', $request->constituent)->get();

        return response()->json(
            $docTemplates->map(function ($docTemplate) {
                $inputs = $docTemplate->inputs;

                // If it's a string, try to decode JSON
                if (is_string($inputs)) {
                    $decoded = json_decode($inputs, true);
                    $inputs = is_array($decoded) ? $decoded : [];
                }

                return [
                    'id' => $docTemplate->id,
                    'code' => $docTemplate->code,
                    'constituent_type' => [
                        'id' => $docTemplate->constituent_type_id,
                        'name' => $docTemplate->constituentTypes[$docTemplate->constituent_type_id] ?? 'Unknown'
                    ],
                    'name' => $docTemplate->name,
                    'inputs' => $inputs,
                ];
            })
        );
    }

    public function contents()
    {
        $contents = BarangayContent::first();

        if (!$contents) {
            return response()->json(['message' => 'No contents found'], 404);
        }

        return response()->json([
            'id' => $contents->id,
            'content' => $contents->content,
        ]);
    }
}
