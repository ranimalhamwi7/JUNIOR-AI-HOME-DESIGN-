
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visions', function (Blueprint $table) {
            $table->id('vision_id');

            $table->foreignId('project_id')
                ->constrained('projects', 'project_id')
                ->cascadeOnDelete()
                ->unique();

            $table->string('vision_title');
            $table->longText('vision_description');
            $table->string('vision_image_path');
            $table->json('recommended_materials');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visions');
    }
};
