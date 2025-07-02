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
        Schema::create('barangay_document_requests', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('barangay_profile_id');
            $table->bigInteger('resident_id');
            $table->bigInteger('barangay_purok_id')->nullable();
            $table->bigInteger('barangay_street_id')->nullable();
            $table->bigInteger('barangay_document_id'); 
            $table->string('purpose')->nullable();
            $table->date('approved_at')->nullable();
            $table->date('rejected_at')->nullable();
            $table->boolean('is_approved')->default(false);
            $table->text('remarks')->nullable();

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
        Schema::dropIfExists('barangay_document_schedules');
    }
};
