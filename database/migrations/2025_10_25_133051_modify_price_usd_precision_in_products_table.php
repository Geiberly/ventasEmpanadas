<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Esto busca la tabla 'products' y modifica la columna 'price_usd'
        // para que tenga 10 dígitos totales y 6 decimales.
        // El ->change() es la clave, que solo es posible gracias
        // al paquete doctrine/dbal que instalamos.
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('price_usd', 10, 6)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Esto revierte el cambio si alguna vez ejecutas "migrate:rollback"
        // Lo dejamos con 8, 2 por si acaso.
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('price_usd', 8, 2)->change();
        });
    }
};
