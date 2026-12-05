<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('engineer_project', function (Blueprint $table) {
            $table->id();

            $table->foreignId('engineer_id')
                ->constrained('engineers', 'engineer_id')
                ->onDelete('cascade');

            $table->foreignId('project_id')
                ->constrained('projects', 'project_id')
                ->onDelete('cascade');

            $table->timestamps();

            $table->unique(['engineer_id', 'project_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('engineer_project');
    }
};
