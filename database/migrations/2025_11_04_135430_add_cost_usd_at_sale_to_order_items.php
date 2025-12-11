<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('order_items')) return;

        Schema::table('order_items', function (Blueprint $table) {
            if (!Schema::hasColumn('order_items', 'cost_usd_at_sale')) {
                $table->decimal('cost_usd_at_sale', 12, 4)->nullable()->after('unit_price_usd');
                $table->index('cost_usd_at_sale', 'oi_cost_at_sale_idx');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('order_items')) return;

        Schema::table('order_items', function (Blueprint $table) {
            if (Schema::hasColumn('order_items', 'cost_usd_at_sale')) {
                $table->dropIndex('oi_cost_at_sale_idx');
                $table->dropColumn('cost_usd_at_sale');
            }
        });
    }
};
