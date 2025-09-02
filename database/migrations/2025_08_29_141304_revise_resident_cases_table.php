<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('resident_cases', function (Blueprint $table) {
            $table->dropColumn(['barangay_case_id', 'role']);

            $table->unsignedBigInteger('barangay_case_id')->after('resident_id');
            $table->string('barangay_case_type')->after('barangay_case_id');
            $table->index(['barangay_case_id', 'barangay_case_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('resident_cases', function (Blueprint $table) {
            $table->bigInteger('barangay_case_id');
            $table->tinyInteger('role')->default(1); // 1: COMPLAINANT; 2: RESPONDENT

            $table->dropIndex(['barangay_case_id', 'barangay_case_type']);
            $table->dropColumn(['barangay_case_id', 'barangay_case_type']);
        });
    }
};
