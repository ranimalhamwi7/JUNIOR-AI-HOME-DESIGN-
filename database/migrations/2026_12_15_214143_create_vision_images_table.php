
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vision_images', function (Blueprint $table) {
            $table->id('vision_image_id');

            $table->unsignedBigInteger('vision_id');
            $table->unsignedBigInteger('room_id')->nullable();

            $table->string('image_path');

            $table->enum('image_type', ['overall', 'room']);

            $table->timestamps();

            $table->foreign('vision_id')
                ->references('vision_id')
                ->on('visions')
                ->cascadeOnDelete();

            $table->foreign('room_id')
                ->references('room_id')
                ->on('rooms')
                ->nullOnDelete();

            $table->index(['vision_id', 'image_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vision_images');
    }
};
