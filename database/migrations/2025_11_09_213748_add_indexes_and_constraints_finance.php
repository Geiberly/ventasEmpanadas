<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // PIVOT product_ingredients
        if (Schema::hasTable('product_ingredients')) {
            Schema::table('product_ingredients', function (Blueprint $t) {
                // Un ingrediente no debe repetirse por producto
                $t->unique(['product_id', 'ingredient_id'], 'pi_unique');
            });
            // qty no negativa
            DB::statement("ALTER TABLE product_ingredients
                ADD CONSTRAINT pi_qty_non_negative CHECK (qty >= 0)");
        }

        // order_items: índices útiles para profits
        if (Schema::hasTable('order_items')) {
            Schema::table('order_items', function (Blueprint $t) {
                $t->index(['product_id', 'created_at'], 'oi_product_created_idx');
            });
            // Totales no negativos
            DB::statement("ALTER TABLE order_items
                ADD CONSTRAINT oi_total_usd_non_negative CHECK (total_usd >= 0)");
            DB::statement("ALTER TABLE order_items
                ADD CONSTRAINT oi_unit_price_usd_non_negative CHECK (unit_price_usd >= 0)");
            DB::statement("ALTER TABLE order_items
                ADD CONSTRAINT oi_cost_at_sale_non_negative CHECK (cost_usd_at_sale IS NULL OR cost_usd_at_sale >= 0)");
        }

        // ingredients: precios y bases no negativas
        if (Schema::hasTable('ingredients')) {
            DB::statement("ALTER TABLE ingredients
                ADD CONSTRAINT ing_cost_non_negative CHECK (cost_usd >= 0)");
            DB::statement("ALTER TABLE ingredients
                ADD CONSTRAINT ing_base_positive CHECK (quantity_base > 0)");
        }
    }

    public function down(): void
    {
        // No retiramos constraints para no romper datos históricos.
    }
};
