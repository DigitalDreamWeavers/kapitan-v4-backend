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
        Schema::table('barangay_personnels', function (Blueprint $table) {
            $table->date('date_of_birth')->nullable()->after('email');
            $table->string('place_of_birth')->nullable()->after('date_of_birth');
            $table->tinyInteger('gender')->after('place_of_birth');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('barangay_personnels', function (Blueprint $table) {
            $table->dropColumn('date_of_birth');
            $table->dropColumn('place_of_birth');
            $table->dropColumn('gender');
        });
    }
};
