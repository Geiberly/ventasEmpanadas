<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('ingredient_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ingredient_id')->constrained()->cascadeOnDelete();
            $table->decimal('cost_usd', 10, 4);        // precio por unidad base
            $table->date('effective_from')->index();   // desde cuándo aplica
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('ingredient_prices');
    }
};
