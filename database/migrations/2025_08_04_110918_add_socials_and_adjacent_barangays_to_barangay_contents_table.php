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
        Schema::table('barangay_contents', function (Blueprint $table) {
            $table->json('socials')->nullable()->after('news'); // { name, url }
            $table->json('adjacent_locations')->nullable()->after('socials'); // { name, url }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('barangay_contents', function (Blueprint $table) {
            $table->dropColumn('socials');
            $table->dropColumn('adjacent_locations');
        });
    }
};
