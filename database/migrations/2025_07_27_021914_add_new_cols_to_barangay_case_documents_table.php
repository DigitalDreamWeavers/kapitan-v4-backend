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
        Schema::table('barangay_case_documents', function (Blueprint $table) {
            $table->string('code')->nullable()->after('id');
            $table->bigInteger('barangay_profile_id')->nullable()->after('barangay_case_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('barangay_case_documents', function (Blueprint $table) {
            $table->dropColumn('code');
            $table->dropColumn('barangay_profile_id');
        });
    }
};
