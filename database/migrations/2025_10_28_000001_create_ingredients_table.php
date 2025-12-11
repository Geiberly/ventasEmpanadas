<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('ingredients', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->enum('unit', ['g', 'ml', 'unidad'])->default('g'); // unidad de uso en receta
            // costo por unidad base (kg = 1000 g, L = 1000 ml, unidad = 1)
            $table->decimal('cost_usd', 10, 4);     // precio por unidad base
            $table->decimal('quantity_base', 10, 3)->default(1000); // 1000 g / 1000 ml / 1 unidad
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('ingredients');
    }
};
