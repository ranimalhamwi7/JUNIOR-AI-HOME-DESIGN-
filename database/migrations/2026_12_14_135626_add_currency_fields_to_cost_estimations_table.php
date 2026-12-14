<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cost_estimations', function (Blueprint $table) {
            $table->decimal('min_total_cost', 12, 2)->nullable();
            $table->decimal('max_total_cost', 12, 2)->nullable();

            $table->decimal('exchange_rate', 12, 2)->nullable();

            $table->decimal('min_total_syp', 15, 2)->nullable();
            $table->decimal('max_total_syp', 15, 2)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('cost_estimations', function (Blueprint $table) {
            $table->dropColumn([
                'min_total_cost',
                'max_total_cost',
                'exchange_rate',
                'min_total_syp',
                'max_total_syp',
            ]);
        });
    }
};