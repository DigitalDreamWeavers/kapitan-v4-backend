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
            $table->renameColumn('sms_credit', 'sms_credits')->default(700.00)->change();
            $table->decimal('ai_credits', 10, 2)->default(700.00)->after('sms_credits');
            $table->decimal('map_credits', 10, 2)->default(700.00)->after('ai_credits');
            $table->decimal('call_credits', 10, 2)->default(700.00)->after('map_credits');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('barangay_profiles', function (Blueprint $table) {
            $table->renameColumn('sms_credits', 'sms_credit')->default(700.00)->change();
            $table->dropColumn(['ai_credits', 'map_credits', 'call_credits']);
        });
    }
};
