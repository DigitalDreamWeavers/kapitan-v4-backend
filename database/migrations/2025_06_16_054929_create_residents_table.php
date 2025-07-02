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
        Schema::create('residents', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->string('code');

            $table->string('province_id');
            $table->string('city_id');
            $table->bigInteger('barangay_id');

            $table->bigInteger('barangay_purok_id')->nullable();
            $table->bigInteger('barangay_street_id')->nullable();

            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->string('suffix')->nullable();
            $table->tinyInteger('gender');
            $table->longText('photo')->nullable();
            $table->string('contact_no')->nullable();
            $table->string('email')->nullable();
            $table->string('house_number')->nullable();
            $table->string('address')->nullable();

            $table->date('date_of_birth')->nullable();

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
        Schema::dropIfExists('residents');
    }
};
