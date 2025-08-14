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
        Schema::table('barangay_contents', function (Blueprint $table) {
            $table->text('location_and_physical_features')->nullable()->after('adjacent_locations');
            $table->json('facilities')->nullable()->after('location_and_physical_features'); // { name, photos }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('barangay_contents', function (Blueprint $table) {
            $table->dropColumn('location_and_physical_features');
            $table->dropColumn('facilities');
        });
    }
};
