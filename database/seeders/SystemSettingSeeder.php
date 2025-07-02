<?php

namespace Database\Seeders;

use App\Models\SystemSetting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SystemSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SystemSetting::create([
            'sms_service' => true,
            'barangay_api_url' => 'https://ws-v2.txtbox.com/messaging/v1/sms/push',
            'barangay_api_code' => '80fb94f9f6359ab8cf34a1da5471ca52',
            'diafaan_otp_host' => 'kapitanphv1.ce9avjc0gdpi.ap-southeast-1.rds.amazonaws.com',
            'diafaan_otp_db' => 'kapitanotp',
            'diafaan_otp_username' => 'kapitanphadmin',
            'diafaan_otp_password' => 'RvGHSkiadqCWnwLkZXeEpoUaYHpFPeDH',
            'diafaan_otp_port' => 5902,
            'is_default' => true,
        ]);
    }
}
