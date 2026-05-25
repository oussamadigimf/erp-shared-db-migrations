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
        Schema::create('charge_share_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('charge_share_id')->constrained('charge_shares')->onDelete('cascade');
            $table->unsignedBigInteger('charge_id')->nullable(); // Reference to the actual charge
            $table->string('name')->nullable();
            $table->text('description')->nullable();
            $table->decimal('fees', 15, 2)->default(0);
            $table->decimal('agent_fees', 15, 2)->default(0);
            $table->integer('order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('charge_share_items');
    }
};
