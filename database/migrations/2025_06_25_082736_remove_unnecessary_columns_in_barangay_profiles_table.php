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
            $table->bigInteger('server_capacity')->default(1024)->change(); // MB

            $table->dropColumn([
                'photo_consumption',
                'record_consumption',
                'document_consumption',
                'external_document_consumption',
                'last_consumption_updated_at',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('barangay_profiles', function (Blueprint $table) {
            //
        });
    }
};
