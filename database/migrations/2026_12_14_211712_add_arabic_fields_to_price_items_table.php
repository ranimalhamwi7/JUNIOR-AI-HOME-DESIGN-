<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('price_items', function (Blueprint $table) {
            $table->string('name_ar')->nullable()->after('name');
            $table->string('category_ar')->nullable()->after('category');
        });
    }

    public function down(): void
    {
        Schema::table('price_items', function (Blueprint $table) {
            $table->dropColumn(['name_ar', 'category_ar']);
        });
    }
};
