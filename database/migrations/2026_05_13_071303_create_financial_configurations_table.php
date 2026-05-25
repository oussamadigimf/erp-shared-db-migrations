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
        Schema::create('financial_configurations', function (Blueprint $table) {
            $table->id();
            $table->string('default_official_fee_reference')->nullable();
            $table->boolean('is_default_local_agent_required')->default(false);
            $table->text('withholding_tax_rules')->nullable();
            $table->text('VAT_treatment_rules')->nullable();
            $table->string('default_billing_currency')->nullable();
            $table->string('FX_conversion_logic_reference')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('financial_configurations');
    }
};
