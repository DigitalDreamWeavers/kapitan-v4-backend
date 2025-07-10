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
        Schema::create('pets', function (Blueprint $table) {
            $table->id();

            $table->string('name', 100);
            $table->string('photo', 100)->nullable();
            $table->date('date_of_birth')->nullable();
            $table->tinyInteger('type'); // 1. dog, 2. cat, 3. bird, 4. fish, 5. other
            $table->tinyInteger('gender')->nullable(); // 1. male, 2. female
            $table->unsignedBigInteger('resident_id');
            $table->foreign('resident_id')->references('id')->on('residents')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pets');
    }
};
