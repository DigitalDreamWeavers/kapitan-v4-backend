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
        Schema::create('invoice_attachments', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('invoice_id');
            $table->tinyInteger('attachment_type')->default(1); // 1: OTHER ATTACHMENT; 2: CHEQUE ATTACHMENT;

            $table->string('name');
            $table->string('description')->nullable();

            $table->string('original_name');
            $table->string('new_name');
            $table->string('type');
            $table->integer('size');
            $table->longText('path');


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
        Schema::dropIfExists('invoice_attachments');
    }
};
