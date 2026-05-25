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
        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->nullable();
            $table->string('status')->default('active');
            $table->decimal('vat', 10, 2)->nullable();
            $table->boolean('applicable')->default(true);
            $table->string('code_iso2', 2)->nullable();
            $table->string('code_iso3', 3)->nullable();
            $table->string('postal_code')->nullable();
            $table->string('location')->nullable();
            $table->foreignId('currency_id')->nullable()->constrained('currencies')->onDelete('set null');
            $table->string('country_local_name')->nullable();
            $table->string('country_arabic_name')->nullable();
            $table->string('default_language')->nullable();
            $table->string('timezone')->nullable();
            $table->string('region')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('countries');
    }
};
