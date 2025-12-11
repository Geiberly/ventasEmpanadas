<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Increase precision for USD amounts in order payments to avoid rounding issues.
     */
    public function up(): void
    {
        DB::statement('ALTER TABLE order_payments ALTER COLUMN amount_usd TYPE NUMERIC(14,4)');
    }

    /**
     * Revert the precision change.
     */
    public function down(): void
    {
        DB::statement('ALTER TABLE order_payments ALTER COLUMN amount_usd TYPE NUMERIC(12,2)');
    }
};
