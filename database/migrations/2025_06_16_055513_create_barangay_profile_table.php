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
        Schema::create('barangay_profiles', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->string('code');

            $table->string('province_id');
            $table->string('city_id');
            $table->bigInteger('barangay_id');

            $table->longText('address')->nullable();
            $table->string('contact_no')->nullable();
            $table->longText('tagline')->nullable();

            $table->longText('barangay_logo')->nullable();
            $table->longText('city_logo')->nullable();

            $table->bigInteger('server_capacity')->default(1000000);

            $table->bigInteger('photo_consumption')->default(0);
            $table->bigInteger('record_consumption')->default(0);
            $table->bigInteger('document_consumption')->default(0);
            $table->bigInteger('external_document_consumption')->default(0);
            $table->date('last_consumption_updated_at')->nullable();

            $table->decimal('sms_credit', 10, 2)->default(0.00);

            $table->tinyInteger('status')->default(1);
            $table->boolean('is_activated')->default(true);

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
        Schema::dropIfExists('barangay_profiles');
    }
};
