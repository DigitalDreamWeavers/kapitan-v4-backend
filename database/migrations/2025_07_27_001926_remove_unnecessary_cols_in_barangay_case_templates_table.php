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
        Schema::table('barangay_case_documents', function (Blueprint $table) {
            $table->dropColumn([
                'keyword',
                'document'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('barangay_case_documents', function (Blueprint $table) {
            $table->string('keyword')->nullable()->after('committees'); //NOT IN USE
            $table->longText('document')->nullable()->after('keyword'); //NOT IN USE
        });
    }
};
