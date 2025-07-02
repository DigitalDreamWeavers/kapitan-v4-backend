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
        Schema::create('barangay_case_templates', function (Blueprint $table) {
            $table->id();
            $table->string('code', 255);
            $table->bigInteger('barangay_profile_id');

            $table->string('case_level', 255); // MEDIATION; CONCILIATION; CFA;
            $table->integer('order_no');

            $table->string('name', 255);
            $table->text('description')->nullable();

            $table->longText('view');
            $table->longText('options')->nullable();
            $table->longText('content')->nullable();
            $table->longText('inputs')->nullable();
            $table->longText('tables')->nullable();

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
        Schema::dropIfExists('barangay_case_templates');
    }
};
