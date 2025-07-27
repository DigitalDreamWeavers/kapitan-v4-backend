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
        Schema::create('barangay_personnels', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('barangay_profile_id');
            $table->string('code');
            $table->string('name');
            $table->bigInteger('position_id');
            $table->string('contact_no')->nullable();
            $table->string('address')->nullable();
            $table->string('email')->nullable();
            $table->string('photo')->nullable();
            $table->boolean('is_active')->default(true);

            //Default columns for soft deletes and auditing
            $table->timestamps();
            $table->softDeletes();
            $table->bigInteger('created_by')->nullable();
            $table->bigInteger('updated_by')->nullable();
            $table->bigInteger('deleted_by')->nullable();
        });

        Schema::table('barangay_positions', function (Blueprint $table) {
            $table->bigInteger('barangay_profile_id')->after('id')->nullable();
            $table->dropColumn('enabled');
            // Drop the unique index first
            $table->dropUnique(['name']); // or dropIndex('barangay_positions_name_unique') if needed

            // Modify the column
            $table->string('name')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barangay_personnels');
        Schema::table('barangay_positions', function (Blueprint $table) {
            $table->dropColumn('barangay_profile_id');
            $table->boolean('enabled')->default(true)->after('description');
            $table->string('name')->unique()->change();
        });
    }
};
