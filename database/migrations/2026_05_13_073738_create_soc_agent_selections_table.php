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
        Schema::create('soc_agent_selections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('charge_share_id')->constrained('charge_shares')->onDelete('cascade');
            $table->foreignId('country_id')->constrained('countries')->onDelete('cascade');
            $table->foreignId('preferred_agent_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->json('selected_agent_ids')->nullable();
            $table->boolean('charges_cloned')->default(false);
            $table->foreignId('selected_by')->constrained('users')->onDelete('cascade');
            $table->timestamp('selected_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('soc_agent_selections');
    }
};
