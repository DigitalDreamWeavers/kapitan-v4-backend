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
        Schema::create('barangay_sms_credits', function (Blueprint $table) {
            $table->id();
            $table->string('code');

            $table->bigInteger('barangay_profile_id');

            $table->date('credit_date');
            $table->tinyInteger('credit_mode'); // 1: REPLENISH; 2: WITHDRAWAL;

            $table->decimal('amount', 10, 2);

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
        Schema::dropIfExists('barangay_sms_credits');
    }
};
