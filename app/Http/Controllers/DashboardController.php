<?php

namespace App\Http\Controllers;

use App\Models\ResidentInformation;
use Carbon\Carbon;
use App\Models\Resident;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Http\Resources\Resident\DashboardResource;

class DashboardController extends Controller
{
    public function myBarangay(Request $request)
    {
        return tenant();
    }

    public function recentResidents()
    {
        $residents = Resident::latest()
            ->take(5)
            ->get();

        return response()->json(DashboardResource::collection($residents));
    }

    public function statistics(Request $request)
    {
        $statistics = [
            'residents' => [
                'total' => tenant()->residents()->count(),
                'this_month' => tenant()->residents()
                    ->whereMonth('created_at', now()->month)
                    ->count(),
            ],
            'users' => [
                'total' => tenant()->profiles()->count(),
                'this_month' => tenant()->profiles()->whereMonth('created_at', now()->month)->count()
            ],
            'establishments' => [
                'total' => tenant()->establishments()->count(),
                'this_month' => tenant()->establishments()
                    ->whereMonth('created_at', now()->month)
                    ->count(),
            ],
            'buildings' => [
                'total' => tenant()->buildings()->count(),
                'this_month' => tenant()->buildings()
                    ->whereMonth('created_at', now()->month)
                    ->count(),
            ],
            'head_of_households' => [
                'total' => tenant()->residents()
                    ->whereHas('information', function ($query) {
                        $query->where('is_household', true);
                    })->count(),

                'this_month' => tenant()->residents()
                    ->whereHas('information', function ($query) {
                        $query->where('is_household', true);
                    })->whereMonth('created_at', now()->month)
                    ->count(),
            ],
            'documents' => [
                'total' => tenant()->documents()->count(),
                'this_month' => tenant()->documents()
                    ->whereMonth('created_at', now()->month)
                    ->count(),
            ],
            'lupon_cases' => [
                'total' => tenant()->luponCases()->count(),
                'this_month' => tenant()->luponCases()
                    ->whereMonth('created_at', now()->month)
                    ->count(),
            ],
            'blotter_cases' => [
                'total' => tenant()->blotterCases()->count(),
                'this_month' => tenant()->blotterCases()
                    ->whereMonth('created_at', now()->month)
                    ->count(),
            ],
        ];

        return response()->json($statistics);
    }

    public function server()
    {
        return [
            'server_capacity' => tenant()->server_capacity,
            'documents' => [
                'files' => tenant()->publicDocuments()->count(),
                'size' => round(tenant()->publicDocuments()->sum('size'), 2)
            ],
            'photos' => [
                'files' => tenant()->publicPhotos()->count(),
                'size' => round(tenant()->publicPhotos()->sum('size'), 2)
            ],
            'external' => [
                'files' => tenant()->externalFiles()->count(),
                'size' => round(tenant()->externalFiles()->sum('size'), 2)
            ],
            'database_usage' => $this->databaseUsage(),
        ];
    }

    private function databaseUsage()
    {

        $tables = [
            'residents',
            'establishments',
            'buildings',
            'barangay_streets',
            'barangay_documents',
            'barangay_cases',
            'barangay_blotters',
            'profiles',
            'barangay_attachments',
            'barangay_business_types',
            'barangay_case_members',
            'barangay_case_officers',
            'barangay_case_settings',
            'barangay_case_templates',
            'barangay_document_requests',
            'barangay_events',
            'barangay_identifications',
            'barangay_identification_template',
            'barangay_invoice_settings',
            'barangay_officials',
            'barangay_profiles',
            'barangay_puroks',
            'barangay_sms_credits',
            'barangays_sms_transactions',
            'barangay_system_settings',
            'barangay_templates',
            'barangay_tourist_spots',
            'roles',
            'permissions',
            'barangay_contents',
            'barangay_document_requests',
            'barangay_personnels'
        ];

        $placeholders = implode(',', array_fill(0, count($tables), '?'));

        $query = "
            SELECT 
                TABLE_NAME AS name,
                ROUND((data_length + index_length) / NULLIF(table_rows, 0)) AS avg_row_size
            FROM information_schema.tables
            WHERE table_schema = ?
            AND table_name IN ($placeholders)
        ";

        $params = array_merge([env('DB_DATABASE')], $tables);

        $results = DB::select($query, $params);

        $usage = [];

        foreach ($results as $table) {
            if (Schema::hasColumn($table->name, 'barangay_profile_id')) {
                $count = DB::table($table->name)
                    ->where('barangay_profile_id', tenant('id'))
                    ->count();
            } else {
                $count = DB::table($table->name)
                    ->where('barangay_id', tenant('barangay_id'))
                    ->count();
            }


            // Rough estimate: average row size * row count
            $estimatedRowSize = $table->avg_row_size ?? 600; // customize per table
            $usage[$table->name] = $count * $estimatedRowSize;
        }

        $totalMB = round(array_sum($usage) / 1024 / 1024, 2);

        return $totalMB;
    }

    public function generatedDocuments()
    {
        $documents = tenant()->templates()->with(['documents'])->get();

        return response()->json($documents->map(function ($document) {
            return [
                'name' => $document->name,
                'count' => $document->documents->count(),
            ];
        }));
    }

    public function residents(Request $request)
    {
        $filter = $request->input('filter', 'gender');

        if ($filter === 'gender') {

            $residents = Resident::select('gender', DB::raw('count(*) as total'))
                ->groupBy('gender')
                ->get();

            return response()->json($residents->map(function ($resident) {
                $residentModel = new Resident();
                return [
                    'label' => $residentModel->genders[$resident->gender],
                    'count' => $resident->total,
                ];
            }));
        }

        if ($filter === 'ageGroup') {
            $now = Carbon::now();

            $residents = Resident::select('date_of_birth')
                ->whereNotNull('date_of_birth') // Exclude those with no birthdate
                ->get();

            $groups = [
                'Minor' => 0,
                'Adult' => 0,
                'Senior Citizen' => 0,
            ];

            foreach ($residents as $resident) {
                $age = $resident->age();

                if ($age < 18) {
                    $groups['Minor']++;
                } elseif ($age < 60) {
                    $groups['Adult']++;
                } else {
                    $groups['Senior Citizen']++;
                }
            }

            return response()->json(
                collect($groups)->map(function ($count, $label) {
                    return [
                        'label' => $label,
                        'count' => $count,
                    ];
                })->values()
            );
        }

        if ($filter === 'civilStatus') {
            $residents = ResidentInformation::select('civil_status', \DB::raw('count(*) as total'))
                ->groupBy('civil_status')
                ->get();

            return response()->json($residents->map(function ($row) {
                $info = new ResidentInformation();
                return [
                    'label' => $info->civilStatuses[$row->civil_status] ?? 'N/A',
                    'count' => $row->total,
                ];
            }));
        }

        if ($filter === 'purok') {
            $residents = Resident::select('barangay_purok_id', DB::raw('count(*) as total'))
                ->groupBy('barangay_purok_id')
                ->get();

            $responses = [];
            $naTotal = 0;

            foreach ($residents as $resident) {
                $purok = tenant()->puroks()->find($resident->barangay_purok_id);

                if (!$purok) {
                    $naTotal += $resident->total;
                    continue;
                }

                $responses[] = [
                    'label' => $purok->name,
                    'count' => $resident->total,
                ];
            }

            // Add N/A if any
            if ($naTotal > 0) {
                $responses[] = [
                    'label' => 'N/A',
                    'count' => $naTotal,
                ];
            }

            return response()->json($responses);
        }

        if ($filter === 'street') {
            $residents = Resident::select('barangay_street_id', DB::raw('count(*) as total'))
                ->groupBy('barangay_street_id')
                ->get();

            $responses = [];
            $naTotal = 0;

            foreach ($residents as $resident) {
                $street = tenant()->streets()->find($resident->barangay_street_id);

                if (!$street) {
                    $naTotal += $resident->total;
                    continue;
                }

                $responses[] = [
                    'label' => $street->name,
                    'count' => $resident->total,
                ];
            }

            // Add N/A if any
            if ($naTotal > 0) {
                $responses[] = [
                    'label' => 'N/A',
                    'count' => $naTotal,
                ];
            }

            return response()->json($responses);
        }

        if ($filter === 'residentType') {
            $residents = ResidentInformation::select('resident_type', \DB::raw('count(*) as total'))
                ->groupBy('resident_type')
                ->get();

            return response()->json($residents->map(function ($row) {
                return [
                    'label' => $row->resident_type ?? 'N/A',
                    'count' => $row->total,
                ];
            }));
        }

        return response()->json([]);
    }

    public function residentsBarGraph(Request $request)
    {
        $filter = $request->input('filter', 'day');

        if ($filter === 'day') {
            // Today's counts
            $today = now()->toDateString();

            $todayTotal = Resident::whereDate('created_at', $today)->count();
            $maleCount = Resident::whereDate('created_at', $today)->where('gender', 1)->count(); // assuming 1 = male
            $femaleCount = Resident::whereDate('created_at', $today)->where('gender', 2)->count(); // assuming 2 = female

            return response()->json([
                'total' => $todayTotal,
                'male' => $maleCount,
                'female' => $femaleCount,
            ]);
        }

        if ($filter === 'week') {
            $startOfWeek = now()->startOfWeek(); // Monday
            $endOfWeek = now()->endOfWeek();     // Sunday

            $results = [];

            for ($date = $startOfWeek->copy(); $date->lte($endOfWeek); $date->addDay()) {
                $total = Resident::whereDate('created_at', $date)->count();
                $male = Resident::whereDate('created_at', $date)->where('gender', 1)->count();
                $female = Resident::whereDate('created_at', $date)->where('gender', 2)->count();

                $results[] = [
                    'label' => $date->format('l'), // e.g. Monday, Tuesday
                    'total' => $total,
                    'male' => $male,
                    'female' => $female,
                ];
            }

            return response()->json($results);
        }

        if ($filter === 'month') {
            $startOfMonth = now()->startOfMonth();
            $endOfMonth = now()->endOfMonth();

            $results = [];

            for ($date = $startOfMonth->copy(); $date->lte($endOfMonth); $date->addDay()) {
                $total = Resident::whereDate('created_at', $date)->count();
                $male = Resident::whereDate('created_at', $date)->where('gender', 1)->count();
                $female = Resident::whereDate('created_at', $date)->where('gender', 2)->count();

                $results[] = [
                    'label' => $date->format('d'), // e.g. 01, 02, ..., 31
                    'total' => $total,
                    'male' => $male,
                    'female' => $female,
                ];
            }

            return response()->json($results);
        }

        if ($filter === 'year') {
            $results = [];
            $currentYear = now()->year;

            for ($month = 1; $month <= 12; $month++) {
                $startOfMonth = Carbon::create($currentYear, $month, 1)->startOfMonth();
                $endOfMonth = $startOfMonth->copy()->endOfMonth();

                $total = Resident::whereYear('created_at', $currentYear)
                    ->whereMonth('created_at', $month)
                    ->count();

                $male = Resident::whereYear('created_at', $currentYear)
                    ->whereMonth('created_at', $month)
                    ->where('gender', 1)
                    ->count();

                $female = Resident::whereYear('created_at', $currentYear)
                    ->whereMonth('created_at', $month)
                    ->where('gender', 2)
                    ->count();

                $results[] = [
                    'label' => $startOfMonth->format('F'), // January, February, etc.
                    'total' => $total,
                    'male' => $male,
                    'female' => $female,
                ];
            }

            return response()->json($results);
        }



        return response()->json([]);
    }

}
