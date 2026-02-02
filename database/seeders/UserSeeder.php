<?php

namespace Database\Seeders;

use App\Models\BarangayProfile;
use App\Models\Profile;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Look up Barangay Tambo, Parañaque from the live database
        $barangay = \App\Models\Barangay::where('name', 'TAMBO')
            ->whereHas('city', function($q) {
                $q->where('name', 'like', '%PARAÑAQUE%');
            })->first();

        if (!$barangay) {
            // Fallback to searching just by name if city relationship fails
            $barangay = \App\Models\Barangay::where('name', 'TAMBO')->first();
        }

        if (!$barangay) {
            $this->command->error('Barangay Tambo not found in the live database! Using fallback ID.');
            $barangayId = 137604014;
            $cityId = '137604000';
            $provinceId = '137600000';
        } else {
            $barangayId = $barangay->id;
            $cityId = $barangay->city_code;
            $provinceId = $barangay->prov_code;
        }

        // 2. Create Barangay Profile
        $barangayProfile = BarangayProfile::updateOrCreate(
            ['code' => 'BRGY-TAMBO'],
            [
                'province_id' => $provinceId,
                'city_id' => $cityId,
                'barangay_id' => $barangayId,
                'address' => 'Barangay Hall, Tambo, Parañaque City, 1701 Philippines',
                'contact_no' => '09123456789',
                'tagline' => 'Tambo: Gateway to Progress',
                'email' => 'tambo@paranaque.gov.ph',
                'status' => 1,
                'is_activated' => true,
                'server_capacity' => 1000000000, 
                'sms_credits' => 1000,
            ]
        );

        // 2. Create Admin Role
        $adminRole = Role::updateOrCreate(
            ['name' => 'Admin'],
            ['barangay_profile_id' => $barangayProfile->id]
        );

        // 3. Create Admin User
        $adminUser = User::updateOrCreate(
            ['username' => 'admin'],
            [
                'email' => 'admin@kapitan.ph',
                'password' => Hash::make('admin'),
                'role_id' => $adminRole->id,
            ]
        );

        // 4. Create User Profile
        Profile::updateOrCreate(
            ['user_id' => $adminUser->id],
            [
                'first_name' => 'System',
                'last_name' => 'Administrator',
                'barangay_profile_id' => $barangayProfile->id,
            ]
        );

        $this->command->info('Admin user (admin/admin) and Barangay Tambo profile created successfully!');
    }
}
