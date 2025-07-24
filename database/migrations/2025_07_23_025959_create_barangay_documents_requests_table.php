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
        Schema::dropIfExists('barangay_document_requests');

        Schema::create('barangay_document_requests', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('barangay_profile_id');
            $table->tinyInteger('constituent'); // 1: RESIDENT; 2: ESTABLISHMENT; 3: BUILDING
            $table->json('constituent_data')->nullable(); // JSON data for the request dynamic fields for resident or establishment or building
            $table->json('document_data')->nullable(); // JSON data for the document input fields
            $table->bigInteger('template_id'); // ID of the document template being requested
            $table->tinyInteger('status')->default(0); // 0: PENDING; 1: APPROVED; 2: REJECTED; 3: COMPLETED
            $table->timestamp('reviewed_at')->nullable();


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
        Schema::dropIfExists('barangay_documents_requests');
    }
};
