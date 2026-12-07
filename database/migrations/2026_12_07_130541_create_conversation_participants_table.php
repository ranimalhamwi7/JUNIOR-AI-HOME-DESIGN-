<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('conversation_participants')) {
            Schema::create('conversation_participants', function (Blueprint $table) {
                $table->id('participant_id');

                $table->foreignId('conversation_id')
                    ->constrained('conversations', 'conversation_id')
                    ->cascadeOnDelete();

                $table->foreignId('user_id')
                    ->constrained('users', 'user_id')
                    ->cascadeOnDelete();

                $table->timestamp('joined_at')->nullable();

                $table->unique(
                    ['conversation_id', 'user_id'],
                    'unique_conversation_user'
                );

                $table->index('user_id', 'participants_user_fk');
            });
        }
    }

    public function down(): void
    {
        ///////
    }
};
