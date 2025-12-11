<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('change_usd', 12, 2)->default(0);
            $table->decimal('change_bs', 12, 2)->default(0);
            $table->decimal('change_credit_usd', 12, 2)->default(0);
            $table->decimal('change_credit_bs', 12, 2)->default(0);
            $table->string('change_option', 20)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['change_usd', 'change_bs', 'change_credit_usd', 'change_credit_bs', 'change_option']);
        });
    }
};

