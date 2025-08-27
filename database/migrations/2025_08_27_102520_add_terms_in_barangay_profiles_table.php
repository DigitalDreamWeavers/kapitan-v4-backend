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
        Schema::table('barangay_profiles', function (Blueprint $table) {
            $table->year('start_term')->nullable()->after('path');
            $table->year('end_term')->nullable()->after('start_term');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('barangay_profiles', function (Blueprint $table) {
            $table->dropColumn(['start_term', 'end_term']);
        });
    }
};
