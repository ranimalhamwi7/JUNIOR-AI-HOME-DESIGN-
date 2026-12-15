<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE houses
            MODIFY preferred_style
            ENUM(
                'Modern',
                'Luxury',
                'Minimal',
                'Classic',
                'Contemporary'
            )
            NULL
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE houses
            MODIFY preferred_style
            ENUM(
                'modern',
                'classic'
            )
            NULL
        ");
    }
};
