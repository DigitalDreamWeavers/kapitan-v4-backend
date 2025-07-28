<?php

namespace Database\Seeders;

use App\Models\BarangayProfile;
use App\Models\Scopes\TenantScope;
use Illuminate\Database\Seeder;
use App\Models\BarangayPosition;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class BarangayPositionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $positions = [
            ['name' => 'Punong Barangay', 'description' => 'The Barangay Captain; the highest-ranking official who leads the barangay and represents it in official matters.'],
            ['name' => 'Barangay Kagawad', 'description' => 'Barangay Councilor; part of the Sangguniang Barangay responsible for passing ordinances and resolutions.'],
            ['name' => 'Barangay Secretary', 'description' => 'Keeps official records of the barangay and prepares resolutions, ordinances, and minutes of meetings.'],
            ['name' => 'Barangay Treasurer', 'description' => 'Handles barangay funds and financial transactions, prepares the budget and disbursement vouchers.'],
            ['name' => 'SK Chairperson', 'description' => 'Sangguniang Kabataan Chairperson; represents the youth and sits as an ex-officio member of the Barangay Council.'],
            ['name' => 'SK Kagawad', 'description' => 'SK Councilor; part of the SK council working on youth-related projects and programs.'],
            ['name' => 'Lupon Chairman', 'description' => 'Presides over the Lupon Tagapamayapa; responsible for overseeing barangay conciliation and mediation.'],
            ['name' => 'Lupon Secretary', 'description' => 'Documents proceedings of the Lupon Tagapamayapa and handles clerical tasks related to mediation.'],
            ['name' => 'Pangkat Chairman', 'description' => 'Leads the Pangkat ng Tagapagkasundo during conciliation of disputes that failed in initial mediation.'],
            ['name' => 'Pangkat Secretary', 'description' => 'Records and assists in the activities and resolutions of the Pangkat ng Tagapagkasundo.'],
            ['name' => 'Pangkat Member', 'description' => 'Serves as a member of the Pangkat ng Tagapagkasundo, involved in resolving disputes.'],
            ['name' => 'Barangay Tanod', 'description' => 'Barangay watchman; helps maintain peace and order and assists in enforcing barangay laws.'],
            ['name' => 'Warrant Officer', 'description' => 'Delivers summons, notices, and warrants issued by the Barangay Justice System.'],
        ];

        // Step 1: Assign barangay_profile_id = 1 to all global (null) positions if any exist
        $globalPositions = BarangayPosition::withoutGlobalScope(TenantScope::class)->whereNull('barangay_profile_id')->get();

        if ($globalPositions->count() === 13) {
            BarangayPosition::withoutGlobalScope(TenantScope::class)
                ->whereNull('barangay_profile_id')
                ->update(['barangay_profile_id' => 1, 'created_at' => now()]);

            $this->command->info('Assigned global positions to Barangay ID: 1');
        } else {
            $this->command->info('No global positions to assign or already assigned.');
        }

        // Step 2: Create copies for other tenants
        $barangayProfiles = BarangayProfile::all();

        foreach ($barangayProfiles as $barangay) {
            if ((int) $barangay->id === 1)
                continue; // Skip first tenant

            if ($barangay->positions()->exists()) {
                $this->command->info("Barangay ID {$barangay->id} already has positions — skipping.");
                continue;
            }

            $records = [];
            foreach ($positions as $position) {
                $records[] = [
                    'name' => $position['name'],
                    'description' => $position['description'],
                    'barangay_profile_id' => $barangay->id,
                    'created_at' => now(),
                ];
            }

            BarangayPosition::insert($records);
            $this->command->info("Created positions for Barangay ID {$barangay->id}");
        }
    }
}
