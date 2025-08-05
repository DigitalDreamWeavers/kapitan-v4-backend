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
        Schema::table('barangay_profiles', function (Blueprint $table) {
            $table->string('path')->unique()->nullable()->after('city_logo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('barangay_profiles', function (Blueprint $table) {
            $table->dropColumn('path');
        });
    }
};
