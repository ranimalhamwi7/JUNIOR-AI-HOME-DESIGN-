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
         Schema::create('engineers', function (Blueprint $table) {
        $table->id('engineer_id');
        $table->string('specialization')->nullable();
        $table->integer('experience_years')->nullable();
        $table->text('portfolio_images')->nullable();
        $table->text('portfolio_description')->nullable();
        $table->foreignId('user_id')->constrained('users', 'user_id')->onDelete('cascade');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('engineers');
    }
};
