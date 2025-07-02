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
        Schema::create('barangay_documents', function (Blueprint $table) {
            $table->id();
            $table->string('code');

            $table->bigInteger('barangay_profile_id');
            $table->bigInteger('constituent_type_id');
            $table->nullableMorphs('constituent');
            $table->morphs('template');

            $table->longText('view');
            $table->longText('options');
            $table->longText('content');
            $table->longText('inputs')->nullable();
            $table->longText('tables')->nullable();
            $table->longText('approvals');

            $table->longText('left_signature')->nullable();
            $table->longText('right_signature')->nullable();
            $table->longText('left_signature_substitute')->nullable();
            $table->longText('right_signature_substitute')->nullable();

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
        Schema::dropIfExists('barangay_documents');
    }
};
