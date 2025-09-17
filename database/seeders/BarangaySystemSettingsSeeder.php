<?php

namespace Database\Seeders;

use App\Models\BarangayProfile;
use App\Models\Scopes\TenantScope;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class BarangaySystemSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $barangayProfiles = BarangayProfile::withoutGlobalScope(TenantScope::class)
            ->get();

        foreach ($barangayProfiles as $profile) {
            if (!$profile->systemSetting->sms_settings) {
                $profile->systemSetting()->update([
                    'sms_settings' => json_encode([
                        'sms_status' => false,
                        'otp_status' => false,
                        'resident_registration_status' => false,
                        'establishment_registration_status' => false,
                        'building_registration_status' => false,
                        'max_char_per_sms' => 159,
                        'credit_per_branding_sms' => 0.6,
                        'credit_per_regular_sms' => 0.4,
                        'credit_threshold' => 0
                    ]),
                ]);
            }

            if (!$profile->systemSetting->ai_settings) {
                $profile->systemSetting()->update([
                    'ai_settings' => json_encode([
                        'activated' => true,
                        'costs' => 2,
                    ])
                ]);
            }

        }
    }
}
