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
        Schema::create('jurisdiction_settings', function (Blueprint $table) {
            $table->id();
            $table->string('filing_system_type')->nullable();
            $table->boolean('multi_class_filing_allowed')->default(false);
            $table->string('opposition_period')->nullable();
            $table->string('renewal_term')->nullable();
            $table->string('renewal_grace_period')->nullable();
            $table->text('publication_requirement')->nullable();
            $table->boolean('substantive_examination_required')->default(false);
            $table->string('official_filing_language')->nullable();
            $table->boolean('power_of_attorney_required')->default(false);
            $table->boolean('legalization_required')->default(false);
            $table->text('priority_claim_rules')->nullable();
            $table->text('use_requirement_rules')->nullable();
            $table->text('recordal_requirements')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jurisdiction_settings');
    }
};
