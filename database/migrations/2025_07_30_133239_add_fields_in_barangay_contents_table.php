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
            $table->text('chairman_message')->nullable()->after('barangay_profile_id');
            $table->longText('history_heritage')->nullable()->after('chairman_message');
            $table->json('quick_facts')->nullable()->after('history_heritage'); // { name, value }
            $table->json('notice_boards')->nullable()->after('quick_facts'); // { title, content, date, document }
            $table->json('trivias')->nullable()->after('notice_boards'); // { content }
            $table->json('tourists_spots')->nullable()->after('trivias'); // { name, description, location, image }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('barangay_contents', function (Blueprint $table) {
            $table->dropColumn('chairman_message');
            $table->dropColumn('history_heritage');
            $table->dropColumn('quick_facts');
            $table->dropColumn('notice_boards');
            $table->dropColumn('trivias');
            $table->dropColumn('tourists_spots');
        });
    }
};
