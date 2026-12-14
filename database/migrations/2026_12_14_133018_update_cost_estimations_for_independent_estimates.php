<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cost_estimations', function (Blueprint $table) {
            $table->foreignId('client_id')
                ->nullable()
                ->after('project_id')
                ->constrained('clients', 'client_id')
                ->cascadeOnDelete();

            $table->dropForeign(['project_id']);

            $table->foreignId('project_id')
                ->nullable()
                ->change();

            $table->foreign('project_id')
                ->references('project_id')
                ->on('projects')
                ->nullOnDelete();
        });

        // Link existing estimations to their project owners.
        DB::table('cost_estimations')
            ->whereNotNull('project_id')
            ->update([
                'client_id' => DB::raw('(
                    SELECT projects.client_id
                    FROM projects
                    WHERE projects.project_id = cost_estimations.project_id
                )')
            ]);
    }

    public function down(): void
    {
        Schema::table('cost_estimations', function (Blueprint $table) {
            $table->dropForeign(['project_id']);
            $table->dropForeign(['client_id']);

            $table->dropColumn('client_id');

            $table->foreignId('project_id')
                ->nullable(false)
                ->change();

            $table->foreign('project_id')
                ->references('project_id')
                ->on('projects')
                ->cascadeOnDelete();
        });
    }
};