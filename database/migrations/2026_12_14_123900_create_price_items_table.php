<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('price_items', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('category');
            $table->string('unit');

            // All prices are stored in USD
            $table->decimal('min_price', 12, 2);
            $table->decimal('max_price', 12, 2);

            // economical, medium, luxury
            $table->string('quality')->nullable();

            // Alternative names used for searching
            $table->json('keywords')->nullable();

            // True for generic category fallback prices
            $table->boolean('is_fallback')->default(false);

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index(['category', 'is_active']);
            $table->index(['is_fallback', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('price_items');
    }
};