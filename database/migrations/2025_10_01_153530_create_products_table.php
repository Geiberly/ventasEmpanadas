<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void
  {
    Schema::create('products', function (Blueprint $table) {
      $table->id();
      $table->string('name', 120);
      $table->string('sku', 50)->unique();
      $table->decimal('price_usd', 10, 6); // <-- ¡SOLUCIÓN! (10 dígitos, 6 decimales)
      $table->integer('stock')->default(0);
      $table->boolean('active')->default(true);
      $table->timestamps();
      $table->index(['name']);
    });
  }
  public function down(): void
  {
    Schema::dropIfExists('products');
  }
};
