<?php

namespace Database\Seeders;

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
        BarangayPosition::insert([
            [
                'id' => 1,
                'name' => 'Punong Barangay',
                'description' => 'The Barangay Captain; the highest-ranking official who leads the barangay and represents it in official matters.'
            ],
            [
                'id' => 2,
                'name' => 'Barangay Kagawad',
                'description' => 'Barangay Councilor; part of the Sangguniang Barangay responsible for passing ordinances and resolutions.'
            ],
            [
                'id' => 3,
                'name' => 'Barangay Secretary',
                'description' => 'Keeps official records of the barangay and prepares resolutions, ordinances, and minutes of meetings.'
            ],
            [
                'id' => 4,
                'name' => 'Barangay Treasurer',
                'description' => 'Handles barangay funds and financial transactions, prepares the budget and disbursement vouchers.'
            ],
            [
                'id' => 5,
                'name' => 'SK Chairperson',
                'description' => 'Sangguniang Kabataan Chairperson; represents the youth and sits as an ex-officio member of the Barangay Council.'
            ],
            [
                'id' => 6,
                'name' => 'SK Kagawad',
                'description' => 'SK Councilor; part of the SK council working on youth-related projects and programs.'
            ],
            [
                'id' => 7,
                'name' => 'Lupon Chairman',
                'description' => 'Presides over the Lupon Tagapamayapa; responsible for overseeing barangay conciliation and mediation.'
            ],
            [
                'id' => 8,
                'name' => 'Lupon Secretary',
                'description' => 'Documents proceedings of the Lupon Tagapamayapa and handles clerical tasks related to mediation.'
            ],
            [
                'id' => 9,
                'name' => 'Pangkat Chairman',
                'description' => 'Leads the Pangkat ng Tagapagkasundo during conciliation of disputes that failed in initial mediation.'
            ],
            [
                'id' => 10,
                'name' => 'Pangkat Secretary',
                'description' => 'Records and assists in the activities and resolutions of the Pangkat ng Tagapagkasundo.'
            ],
            [
                'id' => 11,
                'name' => 'Pangkat Member',
                'description' => 'Serves as a member of the Pangkat ng Tagapagkasundo, involved in resolving disputes.'
            ],
            [
                'id' => 12,
                'name' => 'Barangay Tanod',
                'description' => 'Barangay watchman; helps maintain peace and order and assists in enforcing barangay laws.'
            ],
            [
                'id' => 13,
                'name' => 'Warrant Officer',
                'description' => 'Delivers summons, notices, and warrants issued by the Barangay Justice System.'
            ],
        ]);
    }
}
