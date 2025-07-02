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
        Schema::create('folders', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->bigInteger('barangay_profile_id'); // Foreign key to barangay_profiles table

            $table->foreign('owner_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('parent_id')->references('id')->on('folders')->onDelete('cascade');

            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('files', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->unsignedBigInteger('folder_id')->nullable();
            $table->tinyInteger('mime_type')->nullable(); // 1= jpg, 2= png, 3= pdf, 4 = docx, 5= xlsx, 6= ppt, 7= txt, 8= zip, 9= rar
            $table->decimal('size', 10, 2)->nullable(); // Size in MB
            $table->string('path')->nullable(); // Path to the file
            $table->bigInteger('barangay_profile_id'); // Foreign key to barangay_profiles table

            $table->foreign('owner_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('folder_id')->references('id')->on('folders')->onDelete('cascade');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('files');
        Schema::dropIfExists('folders');
    }
};
