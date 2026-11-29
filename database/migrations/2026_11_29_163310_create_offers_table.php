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
      Schema::create('offers', function (Blueprint $table) {
        $table->id('offer_id');
        $table->double('price')->nullable();
        $table->text('details')->nullable();
        $table->date('submission_date')->nullable();
        $table->string('status')->nullable();
        $table->foreignId('proposal_id')->constrained('proposals', 'proposal_id')->onDelete('cascade');
        $table->foreignId('company_id')->constrained('companies', 'company_id')->onDelete('cascade');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offers');
    }
};
