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
        Schema::create('establishments', function (Blueprint $table) {
            $table->id();
            $table->string('code');

            $table->date('date_registered');

            $table->string('province_id');
            $table->string('city_id');
            $table->bigInteger('barangay_id');

            $table->bigInteger('barangay_purok_id')->nullable();
            $table->bigInteger('barangay_street_id')->nullable();
            $table->bigInteger('barangay_business_type_id')->nullable();

            $table->string('name');
            $table->string('type')->nullable();
            $table->string('contact_no');
            $table->string('email')->nullable();
            $table->string('house_number')->nullable();
            $table->string('address')->nullable();

            $table->string('owner_name');
            $table->string('owner_contact_no');
            $table->string('owner_email')->nullable();
            $table->string('owner_address')->nullable();
            $table->longText('owner_photo')->nullable();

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
        Schema::dropIfExists('establishments');
    }
};
