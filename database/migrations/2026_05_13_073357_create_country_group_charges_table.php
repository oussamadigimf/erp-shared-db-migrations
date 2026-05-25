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
        Schema::create('country_group_charges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('country_group_id')->nullable()->constrained('country_groups')->onDelete('cascade');
            $table->foreignId('parent_id')->nullable()->constrained('country_group_charges')->onDelete('set null');
            $table->foreignId('category_id')->nullable()->constrained('categories')->onDelete('set null');
            $table->foreignId('currency_id')->nullable()->constrained('currencies')->onDelete('set null');
            $table->string('name')->nullable();
            $table->text('description')->nullable();
            $table->string('type')->nullable(); // type(audience)
            $table->string('audience')->nullable();
            $table->decimal('price', 15, 2)->default(0);
            $table->decimal('fees', 15, 2)->default(0);
            $table->decimal('agent_fees', 15, 2)->default(0);
            $table->decimal('discount', 15, 2)->default(0);
            $table->integer('year')->nullable();
            $table->integer('order')->default(0);
            $table->string('unique_key')->nullable()->unique();
            $table->foreignId('tenant_id')->nullable()->constrained('tenants')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('country_group_charges');
    }
};
