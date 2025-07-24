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
        Schema::table('barangay_blotters', function (Blueprint $table) {
            $table->boolean('is_approved')->default(false)->after('remarks');
            $table->timestamp('approved_at')->nullable()->after('is_approved');
            $table->tinyInteger('mode')->default(0)->after('approved_at'); // 1. onsite, 2. online
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('barangay_blotters', function (Blueprint $table) {
            $table->dropColumn(['is_approved', 'approved_at', 'mode']);
        });
    }
};
