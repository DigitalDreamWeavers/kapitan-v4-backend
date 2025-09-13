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
            $table->string('email')->nullable()->after('barangay_id');
            $table->string('imap_key')->nullable()->after('barangay_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('barangay_profiles', function (Blueprint $table) {
            $table->dropColumn(['email', 'imap_key']);
        });
    }
};
