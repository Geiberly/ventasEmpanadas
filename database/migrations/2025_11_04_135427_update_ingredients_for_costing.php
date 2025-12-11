<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('ingredients')) return;

        Schema::table('ingredients', function (Blueprint $table) {
            if (!Schema::hasColumn('ingredients', 'unit')) {
                $table->string('unit', 16)->default('g')->after('name'); // g/ml/u
            }
            if (!Schema::hasColumn('ingredients', 'cost_usd')) {
                $table->decimal('cost_usd', 12, 4)->default(0)->after('unit');
            }
            if (!Schema::hasColumn('ingredients', 'quantity_base')) {
                $table->decimal('quantity_base', 12, 3)->default(1)->after('cost_usd'); // ej. 1000 g
            }
            // opcional: merma por ingrediente
            if (!Schema::hasColumn('ingredients', 'waste_pct')) {
                $table->decimal('waste_pct', 5, 2)->default(0)->after('quantity_base');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('ingredients')) return;

        Schema::table('ingredients', function (Blueprint $table) {
            if (Schema::hasColumn('ingredients', 'waste_pct')) $table->dropColumn('waste_pct');
            // No eliminamos unit/cost_usd/quantity_base para no romper lógica existente.
        });
    }
};
