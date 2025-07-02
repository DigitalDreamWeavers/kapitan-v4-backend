<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('residents_information', function (Blueprint $table) {
            $table->dropColumn('emergency_contact_name');
            $table->dropColumn('emergency_contact_no');
            $table->dropColumn('emergency_contact_address');

            $table->dropColumn('barangay_position');
            $table->dropColumn('barangay_start_date');
            $table->dropColumn('barangay_end_date');

            $table->dropColumn('gsis_sss_no');
            $table->dropColumn('philhealth_no');
            $table->dropColumn('pagibig_no');
            $table->dropColumn('tin_no');
            $table->dropColumn('voters_no');
            $table->dropColumn('precinct_no');

            $table->json('eligibility')->nullable()->after('organ_donor')->change(); 
            $table->json('skills')->nullable()->after('eligibility')->change(); 
            $table->json('health_history')->nullable()->after('skills')->change(); 

            $table->json('government_ids')->nullable()->after('eligibility'); 
            $table->json('barangay_positions')->nullable()->after('government_ids'); 
            $table->json('emergency_contact')->nullable()->after('work_experiences'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('residents_information', function (Blueprint $table) {
            //
        });
    }
};
