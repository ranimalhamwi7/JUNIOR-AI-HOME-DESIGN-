<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {

            $table->id('room_id');

            $table->foreignId('house_id')
                ->constrained('houses', 'house_id')
                ->cascadeOnDelete();

            $table->string('room_type');

            $table->decimal('length', 8, 2);

            $table->decimal('width', 8, 2);

            $table->decimal('area', 8, 2)->nullable();

            $table->text('details')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
