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
        Schema::create('designs', function (Blueprint $table) {
        $table->id('design_id');
        $table->string('design_type')->nullable();
        $table->string('design_image')->nullable();
        $table->string('model_3d')->nullable();
        $table->date('generated_date')->nullable();
        $table->foreignId('project_id')->constrained('projects', 'project_id')->onDelete('cascade');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('designs');
    }
};
