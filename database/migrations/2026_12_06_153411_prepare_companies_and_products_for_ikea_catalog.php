<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {

            $table->string('product_code')
                  ->nullable()
                  ->index();

            $table->string('category')->nullable();

            $table->text('image_url')->nullable();

            $table->json('additional_images')->nullable();

            $table->text('product_url')->nullable();

            $table->string('dimensions')->nullable();

            $table->string('color')->nullable();

            $table->string('country')->nullable();

            $table->string('currency', 10)->nullable();

            $table->string('source')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {

            $table->dropIndex(['product_code']);

            $table->dropColumn([
                'product_code',
                'category',
                'image_url',
                'additional_images',
                'product_url',
                'dimensions',
                'color',
                'country',
                'currency',
                'source',
            ]);
        });
    }
};