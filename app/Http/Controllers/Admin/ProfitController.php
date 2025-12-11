<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ProfitController extends Controller
{
    public function index(Request $request)
    {
        $now   = Carbon::now();
        $range = $request->input('range', 'today'); // today|week|custom

        $from  = $request->date('from');
        $to    = $request->date('to');

        // ===============================
        // 📅 FILTRO DE FECHAS
        // ===============================
        if ($range === 'week') {
            $from = $now->copy()->startOfWeek();
            $to   = $now->copy()->endOfWeek();
        } elseif ($range === 'custom' && $from && $to) {
            $from = Carbon::parse($from)->startOfDay();
            $to   = Carbon::parse($to)->endOfDay();
        } else { // today
            $from = $now->copy()->startOfDay();
            $to   = $now->copy()->endOfDay();
            $range = 'today';
        }

        // ===============================
        // 📊 CONSULTA BASE DE ITEMS
        // ===============================
     
        $items = OrderItem::query()
            ->select([
                'order_items.product_id',
                DB::raw('MAX(order_items.product_name) as product_name'),
                DB::raw('SUM(order_items.quantity) as qty'),
                DB::raw('SUM(order_items.total_usd) as revenue_usd'),
                DB::raw('AVG(order_items.unit_price_usd) as unit_price_avg'),
                DB::raw('MAX(order_items.cost_usd_at_sale) as cost_at_sale_max')
            ])
            ->betweenDates($from, $to)              // ⬅️ scope
            ->groupBy('order_items.product_id')
            ->with(['product.ingredients'])
            ->get();
 


        // ===============================
        // 💰 CÁLCULOS DE COSTO Y MARGEN
        // ===============================
        $rows = $items->map(function ($r) {
            $fallbackCost = (float) optional($r->product)->productionCostUsd() ?? 0.0;
            $unitCost = $r->cost_at_sale_max ? (float) $r->cost_at_sale_max : $fallbackCost;

            $qty     = (int) $r->qty;
            $revenue = (float) $r->revenue_usd;

            $cogs   = $unitCost * $qty;                     // Cost of Goods Sold
            $gross  = $revenue - $cogs;                     // Ganancia bruta total
            $margin = $revenue > 0 ? round(($gross / $revenue) * 100, 2) : 0.0;

            return [
                'product_id'     => $r->product_id,
                'product_name'   => $r->product_name ?? $r->product?->name ?? '—',
                'qty'            => $qty,
                'unit_price_avg' => round((float) $r->unit_price_avg, 4),
                'unit_cost'      => round($unitCost, 4),
                'revenue_usd'    => round($revenue, 2),
                'cogs_usd'       => round($cogs, 2),
                'gross_usd'      => round($gross, 2),
                'margin_pct'     => $margin,
            ];
        });

        // ===============================
        // 🧾 TOTALES GENERALES
        // ===============================
        $totals = [
            'revenue_usd' => round($rows->sum('revenue_usd'), 2),
            'cogs_usd'    => round($rows->sum('cogs_usd'), 2),
            'gross_usd'   => round($rows->sum('gross_usd'), 2),
            'margin_pct'  => $rows->sum('revenue_usd') > 0
                ? round(($rows->sum('gross_usd') / max(0.0001, $rows->sum('revenue_usd'))) * 100, 2)
                : 0.0,
        ];

        // ===============================
        // ⚙️ CALCULADORA RÁPIDA
        // ===============================
        $calc = [
            'use_recipe'     => (bool) $request->boolean('use_recipe', true),
            'product_id'     => $request->input('product_id'),
            'cost_usd'       => (float) $request->input('cost_usd', 0),
            'waste_pct'      => (float) $request->input('waste_pct', 0),
            'fees_pct'       => (float) $request->input('fees_pct', 0),
            'target_margin'  => (float) $request->input('target_margin', 60),
            'effective_cost' => null,
            'suggested'      => null,
        ];

        if ($calc['use_recipe'] && $calc['product_id']) {
            $prod = Product::with('ingredients')->find($calc['product_id']);
            $calc['cost_usd'] = $prod ? $prod->productionCostUsd() : 0.0;
        }

        if ($calc['cost_usd'] > 0) {
            $eff = $calc['cost_usd'] * (1 + $calc['waste_pct'] / 100) * (1 + $calc['fees_pct'] / 100);
            $tm  = max(0.0, min($calc['target_margin'], 95.0)) / 100;
            $price = $tm >= 0.9999 ? $eff * 10 : ($eff / (1 - $tm));
            $calc['effective_cost'] = round($eff, 4);
            $calc['suggested'] = round($price, 2);
        }

        $products = Product::orderBy('name')->get();

        return view('admin.profits.index', compact('rows', 'totals', 'from', 'to', 'range', 'calc', 'products'));
    }

    // ===============================
    // 🧩 REGISTRO / ACTUALIZACIÓN DE COSTOS MANUALES
    // ===============================
    public function storeCost(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'cost_usd'   => ['required', 'numeric', 'min:0'],
            'notes'      => ['nullable', 'string', 'max:500'],
            'effective_from' => ['nullable', 'date'],
        ]);

        if (Schema::hasTable('product_costs')) {
            DB::table('product_costs')
                ->where('product_id', $data['product_id'])
                ->update(['active' => false]);

            DB::table('product_costs')->insert([
                'product_id'     => $data['product_id'],
                'cost_usd'       => $data['cost_usd'],
                'effective_from' => $data['effective_from'] ?? now()->toDateString(),
                'active'         => true,
                'notes'          => $data['notes'] ?? null,
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);
        }

        return back()->with('ok', 'Costo actualizado correctamente.');
    }
}
