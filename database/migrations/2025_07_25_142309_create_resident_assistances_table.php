<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('resident_assistances', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('barangay_profile_id');
            $table->bigInteger('resident_id');

            $table->date('date_received'); // Date when the assistance was received
            $table->string('description'); // Description of the assistance
            $table->text('remarks')->nullable(); // Additional remarks or notes
            $table->text('photo')->nullable(); // Photo of the assistance, if applicable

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
        Schema::dropIfExists('resident_assistances');
    }
};
