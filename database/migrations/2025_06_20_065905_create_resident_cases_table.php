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
        Schema::create('resident_cases', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('resident_id');
            $table->bigInteger('barangay_case_id');
            $table->tinyInteger('role')->default(1); // 1: COMPLAINANT; 2: RESPONDENT
            $table->boolean('is_confirmed')->default(false);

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
        Schema::dropIfExists('resident_cases');
    }
};
