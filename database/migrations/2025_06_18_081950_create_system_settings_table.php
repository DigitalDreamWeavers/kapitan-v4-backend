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
        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('sms_service')->default(1);

            $table->string('barangay_api_url', 255)->nullable();
            $table->string('barangay_api_code', 255)->nullable();

            $table->string('diafaan_otp_host', 255)->nullable();
            $table->string('diafaan_otp_db', 255)->nullable();
            $table->string('diafaan_otp_username', 255)->nullable();
            $table->string('diafaan_otp_password', 255)->nullable();
            $table->string('diafaan_otp_port', 255)->nullable();

            $table->tinyInteger('is_default')->default(1);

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
        Schema::dropIfExists('system_settings');
    }
};
