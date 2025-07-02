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
        Schema::create('barangay_case_settings', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('barangay_profile_id');

            $table->string('case_prefix')->default('CASE');
            $table->longText('header_border')->nullable();

            $table->string('punong_barangay_name', 255)->nullable();
            $table->string('punong_barangay_position', 255)->nullable();
            $table->string('barangay_secretary_name', 255)->nullable();
            $table->string('barangay_secretary_position', 255)->nullable();
            $table->string('lupon_chairman_name', 255)->nullable();
            $table->string('lupon_chairman_position', 255)->nullable();
            $table->string('lupon_secretary_name', 255)->nullable();
            $table->string('lupon_secretary_position', 255)->nullable();
            $table->string('pangkat_chairman_name', 255)->nullable();
            $table->string('pangkat_chairman_position', 255)->nullable();
            $table->string('pangkat_secretary_name', 255)->nullable();
            $table->string('pangkat_secretary_position', 255)->nullable();
            $table->string('pangkat_member_name', 255)->nullable();
            $table->string('pangkat_member_position', 255)->nullable();
            $table->string('warrant_officer_name', 255)->nullable();
            $table->string('warrant_officer_position', 255)->nullable();

            $table->longText('mediator_documents')->nullable(); // JSON data
            $table->longText('conciliator_documents')->nullable(); // JSON data
            $table->longText('cba_documents')->nullable(); // JSON data
            $table->longText('report_documents')->nullable(); // JSON data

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
        Schema::dropIfExists('barangay_case_settings');
    }
};
