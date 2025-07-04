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
        Schema::table('residents_information', function (Blueprint $table) {
            $table->renameColumn('barangay_positions', 'barangay_position');
            $table->longText('skills')->nullable()->change();
            $table->boolean('is_voter')->default(false)->after('is_household');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('residents_information', function (Blueprint $table) {
            //
        });
    }
};
