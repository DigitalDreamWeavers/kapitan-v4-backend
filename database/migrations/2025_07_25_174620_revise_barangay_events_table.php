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
        Schema::table('barangay_events', function (Blueprint $table) {
            $table->renameColumn('barangay_id', 'barangay_profile_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('barangay_events', function (Blueprint $table) {
            $table->renameColumn('barangay_profile_id', 'barangay_id');
        });
    }
};
