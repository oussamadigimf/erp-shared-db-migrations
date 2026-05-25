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
        Schema::create('languages', function (Blueprint $table) {
            $table->id();
            $table->string('language_code')->unique();
            $table->string('writing_direction')->default('LTR'); // LTR / RTL
            $table->string('default_email_templates_per_language')->nullable();
            $table->string('default_document_templates_per_language')->nullable();
            $table->string('client_preferred_language')->nullable();
            $table->string('authority_language_per_country')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('languages');
    }
};
