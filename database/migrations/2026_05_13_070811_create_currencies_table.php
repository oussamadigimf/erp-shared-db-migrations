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
        Schema::create('currencies', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('currency_code')->unique();
            $table->string('currency_symbol')->nullable();
            $table->integer('decimal_precision')->default(2);
            $table->boolean('base_currency_flag')->default(false);
            $table->string('FX_rate_source')->nullable(); // Manual / API
            $table->date('FX_rate_effective_date')->nullable();
            $table->string('historical_FX_storage')->nullable();
            $table->string('rounding_rules')->nullable();
            $table->string('system_must_lock_FX_rate_at')->nullable();
            $table->boolean('quote_approval')->default(false);
            $table->string('invoice_issuance')->nullable();
            $table->date('payment_date')->nullable(); // if commission is cash-based
            $table->decimal('rate', 15, 4)->default(1.0000);
            $table->string('status')->default('active');
            $table->timestamps();
            $table->softDeletes();


            $table->unsignedBigInteger('tenant_id')->nullable();
            $table->index('tenant_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('currencies');
    }
};
