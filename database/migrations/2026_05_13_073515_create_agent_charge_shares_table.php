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
        Schema::create('agent_charge_shares', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('agent_id')->nullable(); // Reference to agent/user
            $table->foreignId('charge_share_id')->constrained('charge_shares')->onDelete('cascade');
            $table->string('token')->nullable();
            $table->string('status')->default('pending');
            $table->decimal('exchange_rate', 15, 6)->default(1.000000);
            $table->decimal('discount', 15, 2)->default(0);
            $table->decimal('vat', 15, 2)->default(0);
            $table->foreignId('currency_id')->nullable()->constrained('currencies');
            $table->foreignId('country_id')->nullable()->constrained('countries');
            $table->timestamp('opened_at')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agent_charge_shares');
    }
};
