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
        Schema::create('charges', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->foreignId('category_id')->nullable()->constrained('categories')->onDelete('set null');
            $table->foreignId('country_id')->nullable()->constrained('countries')->onDelete('cascade');
            $table->foreignId('currency_id')->nullable()->constrained('currencies')->onDelete('set null');
            $table->string('name')->nullable();
            $table->text('description')->nullable();
            $table->string('type')->nullable(); // type
            $table->string('audience')->nullable();
            $table->decimal('price', 15, 2)->default(0);
            $table->decimal('fees', 15, 2)->default(0);
            $table->decimal('agent_fees', 15, 2)->default(0);
            $table->decimal('discount', 15, 2)->default(0);
            $table->integer('year')->nullable();
            $table->integer('order')->default(0);
            $table->string('unique_key')->nullable()->unique();
            $table->foreignId('tenant_id')->nullable()->constrained('tenants')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('charges');
    }
};
