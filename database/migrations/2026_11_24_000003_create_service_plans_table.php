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
        Schema::create('service_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained('services')->cascadeOnUpdate()->cascadeOnDelete();
            $table->enum('tier', ['basic', 'pro', 'vip'])->default('pro')->index();
            $table->string('name');
            $table->string('image_path')->nullable();
            $table->string('duration_label', 100)->nullable();
            $table->string('warranty_label', 100)->nullable();
            $table->string('description', 500)->nullable();
            $table->json('features')->nullable();
            $table->unsignedBigInteger('price_1m')->nullable();
            $table->unsignedBigInteger('price_3m')->nullable();
            $table->unsignedBigInteger('price_12m')->nullable();
            $table->integer('stock')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['service_id', 'is_active', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_plans');
    }
};
