<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('houses', function (Blueprint $table) {

            $table->enum('property_condition', [
                'new_house',
                'needs_renovation'
            ])->nullable();

            $table->string('north_direction')->default('North');
        });
    }

    public function down(): void
    {
        Schema::table('houses', function (Blueprint $table) {

            $table->dropColumn([
                'property_condition',
                'north_direction'
            ]);
        });
    }
};
