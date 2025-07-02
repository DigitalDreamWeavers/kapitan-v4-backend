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
        Schema::create('barangay_officials', function (Blueprint $table) {
            $table->id();
            $table->string('code');

            $table->bigInteger('barangay_profile_id');

            $table->bigInteger('position_id');

            $table->tinyInteger('order_no');

            $table->string('name');
            $table->string('prefix');
            $table->longText('committees')->nullable();

            $table->longText('photo')->nullable();
            $table->longText('signature')->nullable();

            $table->tinyInteger('show_certificate')->default(1);
            $table->tinyInteger('show_certificate_photo')->default(1);
            $table->tinyInteger('show_certificate_position')->default(1);
            $table->tinyInteger('show_certificate_committees')->default(1);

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
        Schema::dropIfExists('barangay_officials');
    }
};
