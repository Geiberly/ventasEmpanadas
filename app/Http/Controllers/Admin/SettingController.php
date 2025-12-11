<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SettingController extends Controller
{
    public function edit()
    {
        $data = [
            'merma_global_pct'        => setting('merma_global_pct', 0),
            'tarifas_pct'             => setting('tarifas_pct', 0),
            'empaque_unitario_usd'    => setting('empaque_unitario_usd', 0),
            'mano_obra_unitaria_usd'  => setting('mano_obra_unitaria_usd', 0),
            'energia_unitaria_usd'    => setting('energia_unitaria_usd', 0),
        ];

        return view('admin.settings.costs', compact('data'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'merma_global_pct'        => ['required', 'numeric', 'min:0', 'max:100'],
            'tarifas_pct'             => ['required', 'numeric', 'min:0', 'max:100'],
            'empaque_unitario_usd'    => ['required', 'numeric', 'min:0'],
            'mano_obra_unitaria_usd'  => ['required', 'numeric', 'min:0'],
            'energia_unitaria_usd'    => ['required', 'numeric', 'min:0'],
        ]);

        DB::transaction(function () use ($validated) {
            foreach ($validated as $key => $value) {
                setting_put($key, $value);
            }
        });

        return back()->with('ok', 'Configuracion de costos actualizada correctamente.');
    }
}

