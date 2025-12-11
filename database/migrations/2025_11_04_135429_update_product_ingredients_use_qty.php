<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('product_ingredients')) return;

        // Si existe column quantity_used y no existe qty, renombrar
        if (Schema::hasColumn('product_ingredients', 'quantity_used') && !Schema::hasColumn('product_ingredients', 'qty')) {
            Schema::table('product_ingredients', function (Blueprint $table) {
                $table->decimal('qty', 12, 3)->nullable()->after('ingredient_id');
            });
            // copiar datos
            DB::statement('UPDATE product_ingredients SET qty = quantity_used');
            // quitar columna vieja
            Schema::table('product_ingredients', function (Blueprint $table) {
                $table->dropColumn('quantity_used');
            });
        }

        // Si no existe qty, crearlo
        if (!Schema::hasColumn('product_ingredients', 'qty')) {
            Schema::table('product_ingredients', function (Blueprint $table) {
                $table->decimal('qty', 12, 3)->default(0)->after('ingredient_id');
            });
        }

        // Índices útiles
        Schema::table('product_ingredients', function (Blueprint $table) {
            $table->index(['product_id', 'ingredient_id'], 'pi_product_ingredient_idx');
        });
    }

    public function down(): void
    {
        // No revertimos a quantity_used. Dejar qty.
    }
};