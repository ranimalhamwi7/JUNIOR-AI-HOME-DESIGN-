<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cost_estimation_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('estimation_id')
                ->constrained('cost_estimations', 'estimation_id')
                ->cascadeOnDelete();

            $table->foreignId('price_item_id')
                ->nullable()
                ->constrained('price_items')
                ->nullOnDelete();

            // Product or service information saved at estimation time
            $table->string('name');
            $table->string('category')->nullable();
            $table->string('unit')->nullable();

            // Estimated quantity
            $table->decimal('quantity', 10, 2)->default(1);

            // Unit prices in USD
            $table->decimal('min_unit_price', 12, 2);
            $table->decimal('max_unit_price', 12, 2);

            // Total prices for this item in USD
            $table->decimal('min_total_price', 12, 2);
            $table->decimal('max_total_price', 12, 2);

            $table->timestamps();

            $table->index('estimation_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cost_estimation_items');
    }
};