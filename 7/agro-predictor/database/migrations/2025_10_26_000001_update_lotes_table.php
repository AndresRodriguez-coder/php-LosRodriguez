<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('lotes', function (Blueprint $table) {
            // add index on nombre if not exists
            $table->index('nombre');

            // add soft deletes column
            $table->softDeletes();
        });

        // Try to add a check constraint to ensure area >= 0. Not all DB engines enforce it; wrapped in try/catch.
        try {
            DB::statement("ALTER TABLE lotes ADD CONSTRAINT chk_lotes_area_nonnegative CHECK (area >= 0)");
        } catch (\Throwable $e) {
            // Ignore if DB doesn't support native check constraints or constraint already exists
        }
    }

    public function down(): void
    {
        // Drop the constraint if possible, then remove index and softDeletes column
        try {
            DB::statement("ALTER TABLE lotes DROP CONSTRAINT IF EXISTS chk_lotes_area_nonnegative");
        } catch (\Throwable $e) {
            // ignore
        }

        Schema::table('lotes', function (Blueprint $table) {
            $table->dropIndex(['nombre']);
            $table->dropSoftDeletes();
        });
    }
};
