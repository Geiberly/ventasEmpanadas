<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Caso A: no existe tabla settings (Key-Value simple)
        if (!Schema::hasTable('settings')) {
            Schema::create('settings', function (Blueprint $table) {
                $table->id();
                $table->string('key')->unique();
                $table->string('value')->nullable();
                $table->timestamps();
            });
        }

        // Seed por defecto si no existen
        $defaults = [
            'merma_global_pct'        => '0',
            'tarifas_pct'             => '0',
            'empaque_unitario_usd'    => '0',
            'mano_obra_unitaria_usd'  => '0',
            'energia_unitaria_usd'    => '0',
            // 'usd_rate'             => '0' // si ya lo manejas aparte, omite
        ];

        foreach ($defaults as $k => $v) {
            $exists = DB::table('settings')->where('key', $k)->exists();
            if (!$exists) {
                DB::table('settings')->insert([
                    'key' => $k, 'value' => $v, 'created_at' => now(), 'updated_at' => now()
                ]);
            }
        }
    }

    public function down(): void
    {
        // No borramos settings.
    }
};
