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
        Schema::create('barangay_case_proceedings', function (Blueprint $table) {
            $table->id();

            $table->bigInteger('barangay_case_id');
            $table->string('case_level');

            $table->date('scheduled_date');
            $table->time('scheduled_time');

            $table->integer('proceeding_no');
            $table->longText('proceedings');

            $table->longText('remarks')->nullable();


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
        Schema::dropIfExists('barangay_case_proceedings');
    }
};
