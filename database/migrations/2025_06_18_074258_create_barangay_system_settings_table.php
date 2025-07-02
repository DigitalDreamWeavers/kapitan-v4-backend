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
        Schema::create('barangay_system_settings', function (Blueprint $table) {
            $table->id();

            $table->bigInteger('barangay_profile_id');

            $table->tinyInteger('sms_status')->default(0);
            $table->tinyInteger('otp_status')->default(0);
            $table->tinyInteger('resident_registration_status')->default(0);
            $table->tinyInteger('establishment_registration_status')->default(0);
            $table->tinyInteger('building_registration_status')->default(0);

            $table->integer('max_char_per_sms')->default(159);
            $table->decimal('credit_per_branding_sms', 10, 2)->default(0.60);
            $table->decimal('credit_per_regular_sms', 10, 2)->default(0.40);
            $table->decimal('credit_threshold')->default(0.00);

            $table->string('header_name')->nullable();
            $table->string('footer_name')->nullable();

            $table->string('branding_api_url')->nullable();
            $table->string('branding_api_code')->nullable();
            $table->string('branding_api_priority')->nullable();
            $table->string('branding_api_password')->nullable();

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
        Schema::dropIfExists('barangay_system_settings');
    }
};
