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
        Schema::table('residents_information', function (Blueprint $table) {
            $table->longText('health_history')->nullable()->change();
            $table->renameColumn('eligibility', 'eligibilities');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('residents_information', function (Blueprint $table) {
            //
        });
    }
};
