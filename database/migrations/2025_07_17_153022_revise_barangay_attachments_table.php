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
        Schema::table('barangay_attachments', function (Blueprint $table) {
            $table->dropColumn('original_name', 'new_name', 'size', 'type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('barangay_attachments', function (Blueprint $table) {
            $table->string('original_name');
            $table->string('new_name');
            $table->string('type');
            $table->integer('size');
        });
    }
};
