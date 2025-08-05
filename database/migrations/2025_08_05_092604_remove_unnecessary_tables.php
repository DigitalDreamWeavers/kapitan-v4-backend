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
        Schema::dropIfExists('sms_transactions');
        Schema::dropIfExists('sms_credits');
        Schema::dropIfExists('barangay_tourists_spots');
        Schema::dropIfExists('invoices');
        Schema::dropIfExists('invoice_attachments');
        Schema::dropIfExists('invoice_inclusions');
        Schema::dropIfExists('invoice_payments');
        Schema::dropIfExists('barangay_sms_transactions');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
