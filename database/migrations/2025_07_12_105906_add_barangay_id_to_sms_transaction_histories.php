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
        Schema::table('sms_transaction_histories', function (Blueprint $table) {
            //
            $table->unsignedBigInteger('barangay_id')->nullable()->after('message');
            $table->foreign('barangay_id')
                ->references('barangay_id')
                ->on('barangay_profiles')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sms_transaction_histories', function (Blueprint $table) {
            //

            $table->dropForeign(['barangay_id']);
            $table->dropColumn('barangay_id');
        });
    }
};
