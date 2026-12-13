<?php

use Illuminate\Database\Migrations\Migration;

/*
 * Compatibility guard: an earlier development ZIP accidentally contained a
 * migration that removed notifications. Keep this filename so extracting the
 * corrected project replaces that file with a safe no-op.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Intentionally do not drop the notifications table.
    }

    public function down(): void
    {
        // Intentionally preserve notification data.
    }
};
