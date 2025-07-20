<?php

namespace App\Http\Controllers;

use App\Http\Resources\Resident\DashboardResource;
use App\Models\Resident;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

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

    public function generatedDocuments(Request $request)
    {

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
            'permissions'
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
}
