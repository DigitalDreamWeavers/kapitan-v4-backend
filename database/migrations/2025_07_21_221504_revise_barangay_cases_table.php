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
        Schema::table('barangay_cases', function (Blueprint $table) {
            $table->dropColumn(
                'remarks',
                'action_taken',
                'status_of_compliance',
                'initial_confrontation_date',
                'settlement_or_award_date',
                'execution_of_settlement_or_award_date',
                'main_point_of_agreement',
                'summary_of_proceedings',
                'amicable_settlement',
                'punong_barangay_position',
                'barangay_secretary_position',
                'lupon_chairman_position',
                'lupon_secretary_position',
                'pangkat_chairman_position',
                'pangkat_chairman_name',
                'pangkat_secretary_position',
                'pangkat_secretary_name',
                'pangkat_member_position',
                'warrant_officer_position'
            );
        });

        Schema::table('barangay_case_settings', function (Blueprint $table) {
            $table->dropColumn(
                'punong_barangay_position',
                'barangay_secretary_position',
                'lupon_chairman_position',
                'lupon_secretary_position',
                'pangkat_chairman_position',
                'pangkat_chairman_name',
                'pangkat_secretary_position',
                'pangkat_secretary_name',
                'pangkat_member_position',
                'warrant_officer_position'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('barangay_cases', function (Blueprint $table) {
            $table->string('remarks')->nullable();
            $table->string('action_taken')->nullable();
            $table->string('status_of_compliance')->nullable();
            $table->date('initial_confrontation_date')->nullable();
            $table->date('settlement_or_award_date')->nullable();
            $table->date('execution_of_settlement_or_award_date')->nullable();
            $table->text('main_point_of_agreement')->nullable();
            $table->text('summary_of_proceedings')->nullable();
            $table->boolean('amicable_settlement')->default(false);
            $table->string('punong_barangay_position')->nullable();
            $table->string('barangay_secretary_position')->nullable();
            $table->string('lupon_chairman_position')->nullable();
            $table->string('lupon_secretary_position')->nullable();
            $table->string('pangkat_chairman_position')->nullable();
            $table->string('pangkat_chairman_name')->nullable();
            $table->string('pangkat_secretary_position')->nullable();
            $table->string('pangkat_secretary_name')->nullable();
            $table->string('pangkat_member_position')->nullable();
            $table->string('warrant_officer_position')->nullable();
        });

        Schema::table('barangay_case_settings', function (Blueprint $table) {
            $table->string('punong_barangay_position')->nullable();
            $table->string('barangay_secretary_position')->nullable();
            $table->string('lupon_chairman_position')->nullable();
            $table->string('lupon_secretary_position')->nullable();
            $table->string('pangkat_chairman_position')->nullable();
            $table->string('pangkat_chairman_name')->nullable();
            $table->string('pangkat_secretary_position')->nullable();
            $table->string('pangkat_secretary_name')->nullable();
            $table->string('pangkat_member_position')->nullable();
            $table->string('warrant_officer_position')->nullable();
        });
    }
};
