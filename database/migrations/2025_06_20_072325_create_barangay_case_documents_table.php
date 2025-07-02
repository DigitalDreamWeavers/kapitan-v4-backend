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
        Schema::create('barangay_case_documents', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('barangay_case_id');

            $table->string('case_level');
            $table->string('name');

            $table->longText('view')->nullable();
            $table->longText('options')->nullable();
            $table->longText('content')->nullable();
            $table->longText('inputs')->nullable();
            $table->longText('tables')->nullable();
            $table->longText('committees')->nullable();


            $table->string('keyword')->nullable(); //NOT IN USE
            $table->longText('document')->nullable(); //NOT IN USE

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
        Schema::dropIfExists('barangay_case_documents');
    }
};
