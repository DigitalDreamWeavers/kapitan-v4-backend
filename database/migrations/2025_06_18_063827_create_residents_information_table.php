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
        Schema::create('residents_information', function (Blueprint $table) {
            $table->id();

            $table->bigInteger('resident_id')->unique();

            $table->string('place_of_birth')->nullable();
            $table->tinyInteger('civil_status')->nullable();

            $table->longText('left_thumbmark')->nullable();
            $table->longText('right_thumbmark')->nullable();
            $table->longText('signature')->nullable();

            $table->tinyInteger('is_household')->default(0);
            $table->string('resident_type')->nullable();
            $table->string('precinct_no')->nullable();
            $table->string('citizenship')->nullable();
            $table->string('religion')->nullable();
            $table->string('eligibility')->nullable();
            $table->string('blood_type')->nullable();

            $table->longText('health_history')->nullable();
            $table->longText('skills')->nullable();
            $table->longText('pending')->nullable();

            $table->string('gsis_sss_no')->nullable();
            $table->string('philhealth_no')->nullable();
            $table->string('pagibig_no')->nullable();
            $table->string('tin_no')->nullable();
            $table->string('voters_no')->nullable();
            $table->string('organ_donor')->nullable();

            $table->json('educational_attainment')->nullable();

            $table->longText('work_experiences')->nullable();

            $table->string('barangay_position')->nullable();
            $table->date('barangay_start_date')->nullable();
            $table->date('barangay_end_date')->nullable();

            $table->string('emergency_contact_name')->nullable();
            $table->string('emergency_contact_address')->nullable();
            $table->string('emergency_contact_no')->nullable();

            //Default columns for soft deletes and auditing
            $table->timestamps();
            $table->softDeletes();
            $table->bigInteger('created_by')->nullable();
            $table->bigInteger('updated_by')->nullable();
            $table->bigInteger('deleted_by')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('residents_information');
    }
};
