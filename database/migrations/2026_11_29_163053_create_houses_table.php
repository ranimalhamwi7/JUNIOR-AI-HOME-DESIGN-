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
        Schema::create('houses', function (Blueprint $table) {
        $table->id('house_id');
        $table->double('area')->nullable();
        $table->integer('number_of_rooms')->nullable();
        $table->string('location')->nullable();
        $table->string('house_condition')->nullable();
        $table->string('floor_type')->nullable();
        $table->string('house_direction')->nullable();
        $table->text('images')->nullable();
        $table->foreignId('client_id')->constrained('clients', 'client_id')->onDelete('cascade');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('houses');
    }
};
