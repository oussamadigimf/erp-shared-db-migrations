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
        Schema::create('cities', function (Blueprint $table) {
            $table->id();
            $table->string('city_id')->nullable(); // External or manual ID reference
            $table->string('city_name');
            $table->foreignId('country_id')->constrained('countries')->onDelete('cascade');
            $table->string('timezone_override')->nullable();
            $table->string('court_jurisdiction_reference')->nullable();
            $table->boolean('branch_presence')->default(false);
            $table->string('address_formatting_rule')->nullable();
            $table->string('public_holiday_calendar_reference')->nullable();
            $table->string('city_code')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cities');
    }
};
