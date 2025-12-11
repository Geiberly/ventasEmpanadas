<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Campos para registrar el vuelto entregado al cliente
            $table->decimal('change_return_usd', 12, 2)->default(0)->after('total_bs');
            $table->decimal('change_return_bs', 12, 2)->default(0)->after('change_return_usd');
            $table->string('change_return_usd_method')->nullable()->after('change_return_bs');
            $table->string('change_return_bs_method')->nullable()->after('change_return_usd_method');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'change_return_usd',
                'change_return_bs',
                'change_return_usd_method',
                'change_return_bs_method',
            ]);
        });
    }
};