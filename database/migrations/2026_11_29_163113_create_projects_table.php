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
        Schema::create('projects', function (Blueprint $table) {
        $table->id('project_id');
        $table->double('budget')->nullable();
        $table->text('project_goal')->nullable();
        $table->string('service_type')->nullable();
        $table->string('status')->nullable();
        $table->text('recommended_materials')->nullable();
        $table->text('recommended_companies')->nullable();
        $table->text('recommended_engineers')->nullable();
        $table->foreignId('client_id')->constrained('clients', 'client_id')->onDelete('cascade');
        $table->foreignId('house_id')->nullable()->constrained('houses', 'house_id')->onDelete('set null');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
