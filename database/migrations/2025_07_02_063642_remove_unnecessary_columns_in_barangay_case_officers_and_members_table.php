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
        Schema::table('barangay_case_officers', function (Blueprint $table) {
            $table->dropColumn(['order_no', 'enabled']);
        });

        Schema::table('barangay_case_members', function (Blueprint $table) {
            $table->dropColumn(['order_no', 'enabled']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('barangay_case_officers', function (Blueprint $table) {
            //
        });

        Schema::table('barangay_case_members', function (Blueprint $table) {
            //
        });
    }
};
