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
        Schema::create('regional_ip_rule_engines', function (Blueprint $table) {
            $table->id();
            $table->text('deadline_calculation_logic')->nullable();
            $table->text('opposition_deadline_formula')->nullable();
            $table->string('renewal_reminder_cycles')->nullable();
            $table->text('watch_alert_logic')->nullable();
            $table->string('mandatory_local_agent_rule')->nullable();
            $table->boolean('automatic_service_requirement_generation')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('regional_ip_rule_engines');
    }
};
