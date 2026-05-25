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
        Schema::create('watch_configrations', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_watch_available')->default(false);
            $table->string('official_publication_frequency')->nullable();
            $table->string('opposition_publication_sequence')->nullable();
            $table->string('register_search_availability')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('watch_configrations');
    }
};
