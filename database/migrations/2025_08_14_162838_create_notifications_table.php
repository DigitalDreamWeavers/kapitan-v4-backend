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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id');
            $table->string('title');
            $table->text('message');
            $table->tinyInteger('type')->default(1); // 1 info, 2 warning, 3 success, 4 error, 5 system
            $table->string('path')->nullable(); // Path to the notification resource, if applicable
            $table->dateTime('read_at')->nullable(); // Timestamp when the notification was read
            $table->dateTime('sent_at')->nullable(); // Timestamp when the notification was sent

            //Default columns for soft deletes and auditing
            $table->timestamps();
            $table->softDeletes();
            $table->bigInteger('created_by')->nullable();
            $table->bigInteger('updated_by')->nullable();
            $table->bigInteger('deleted_by')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
