<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function index()
    {
        $now = Carbon::now();

        // KPIs rápidos
        $today = Order::selectRaw('COALESCE(SUM(total_usd),0) usd, COUNT(*) orders')
            ->whereBetween('created_at', [$now->copy()->startOfDay(), $now->copy()->endOfDay()])
            ->first();

        $week = Order::selectRaw('COALESCE(SUM(total_usd),0) usd, COUNT(*) orders')
            ->where('created_at', '>=', $now->copy()->startOfWeek())
            ->first();

        $month = Order::selectRaw('COALESCE(SUM(total_usd),0) usd, COALESCE(SUM(total_bs),0) bs, COUNT(*) orders')
            ->where('created_at', '>=', $now->copy()->startOfMonth())
            ->first();

        // Diaria (14 días)
        $dailySales = Order::selectRaw("date_trunc('day', created_at) as day, SUM(total_usd) as usd, SUM(total_bs) as bs, COUNT(*) as orders")
            ->where('created_at', '>=', $now->copy()->subDays(13)->startOfDay())
            ->groupByRaw("date_trunc('day', created_at)")
            ->orderByRaw("date_trunc('day', created_at)")
            ->get()
            ->map(fn ($r) => [
                'label'  => Carbon::parse($r->day)->format('d M'),
                'usd'    => (float) $r->usd,
                'bs'     => (float) $r->bs,
                'orders' => (int) $r->orders,
            ]);

        // Semanal (8 semanas)
        $weeklySales = Order::selectRaw("date_trunc('week', created_at) as week_start, SUM(total_usd) as total_usd, SUM(total_bs) as total_bs, COUNT(*) as orders")
            ->where('created_at', '>=', $now->copy()->subWeeks(8)->startOfWeek())
            ->groupByRaw("date_trunc('week', created_at)")
            ->orderByRaw("date_trunc('week', created_at)")
            ->get()
            ->map(function ($row) {
                $ws = Carbon::parse($row->week_start)->startOfDay();
                $we = $ws->copy()->endOfWeek();
                return [
                    'start'     => $ws,
                    'end'       => $we,
                    'label'     => 'Semana ' . $ws->isoWeek . ' (' . $ws->format('d M') . ' - ' . $we->format('d M') . ')',
                    'total_usd' => (float) $row->total_usd,
                    'total_bs'  => (float) $row->total_bs,
                    'orders'    => (int) $row->orders,
                ];
            });

        // Mensual (12 meses)
        $monthlySales = Order::selectRaw("date_trunc('month', created_at) as month, SUM(total_usd) as usd, SUM(total_bs) as bs, COUNT(*) as orders")
            ->where('created_at', '>=', $now->copy()->subMonths(11)->startOfMonth())
            ->groupByRaw("date_trunc('month', created_at)")
            ->orderByRaw("date_trunc('month', created_at)")
            ->get()
            ->map(fn ($r) => [
                'label'  => Carbon::parse($r->month)->isoFormat('MMM YYYY'),
                'usd'    => (float) $r->usd,
                'bs'     => (float) $r->bs,
                'orders' => (int) $r->orders,
            ]);

        // Top productos
        $topProducts = OrderItem::select(
            'product_id',
            'product_name',
            DB::raw('SUM(quantity) as total_quantity'),
            DB::raw('SUM(total_usd) as total_usd')
        )
            ->groupBy('product_id', 'product_name')
            ->orderByDesc(DB::raw('SUM(quantity)'))
            ->limit(5)
            ->get();

        $topProductsChart = $topProducts->map(fn ($p) => [
            'label' => $p->product_name ?: 'Producto',
            'qty'   => (int) $p->total_quantity,
            'usd'   => (float) $p->total_usd,
        ]);

        $maxWeeklyUsd = max($weeklySales->pluck('total_usd')->all() ?: [0]);

        // ===== AGRUPACIÓN POR CATEGORÍA (últimos 14 días) =====
        $from = $now->copy()->subDays(13)->startOfDay();

        // Unidades por día y categoría
        $dailyByCategory = DB::table('order_items as oi')
            ->join('orders as o', 'o.id', '=', 'oi.order_id')
            ->join('products as p', 'p.id', '=', 'oi.product_id')
            ->leftJoin('product_categories as pc', 'pc.id', '=', 'p.category_id')
            ->where('o.created_at', '>=', $from)
            ->selectRaw("
                date_trunc('day', o.created_at) as day,
                COALESCE(NULLIF(TRIM(pc.name), ''), 'Sin categoría') as category,
                SUM(oi.quantity) as qty
            ")
            ->groupByRaw("
                date_trunc('day', o.created_at),
                COALESCE(NULLIF(TRIM(pc.name), ''), 'Sin categoría')
            ")
            ->orderByRaw("date_trunc('day', o.created_at)")
            ->get();

        // Eje X uniforme (14 días) para graficar/tabla
        $days   = collect(range(0, 13))->map(fn ($i) => $now->copy()->subDays(13 - $i)->startOfDay());
        $labels = $days->map(fn ($d) => $d->format('d M'));

        // categorías únicas
        $categories = $dailyByCategory->pluck('category')->unique()->values();

        // matriz day x category -> qty
        $seriesByCat = $categories->mapWithKeys(function ($cat) use ($days, $dailyByCategory) {
            $points = $days->map(function ($d) use ($dailyByCategory, $cat) {
                $row = $dailyByCategory->first(fn ($r) => Carbon::parse($r->day)->equalTo($d) && $r->category === $cat);
                return (int) ($row->qty ?? 0);
            });
            return [$cat => $points];
        });

        // Detalle: por producto dentro de cada categoría (14 días)
        $dailyByProductCat = DB::table('order_items as oi')
            ->join('orders as o', 'o.id', '=', 'oi.order_id')
            ->join('products as p', 'p.id', '=', 'oi.product_id')
            ->leftJoin('product_categories as pc', 'pc.id', '=', 'p.category_id')
            ->where('o.created_at', '>=', $from)
            ->selectRaw("
                date_trunc('day', o.created_at) as day,
                COALESCE(NULLIF(TRIM(pc.name), ''), 'Sin categoría') as category,
                oi.product_id, oi.product_name,
                SUM(oi.quantity) as qty
            ")
            ->groupByRaw("
                date_trunc('day', o.created_at),
                COALESCE(NULLIF(TRIM(pc.name), ''), 'Sin categoría'),
                oi.product_id, oi.product_name
            ")
            ->orderByRaw("date_trunc('day', o.created_at)")
            ->get();

        // grouped[category][product_id] = ['name'=>..., 'daily'=>[14]]
        $grouped = [];
        foreach ($dailyByProductCat as $row) {
            $cat = $row->category;
            $pid = $row->product_id;
            $grouped[$cat] ??= [];
            $grouped[$cat][$pid] ??= [
                'name'  => $row->product_name ?? 'Producto',
                'daily' => array_fill(0, 14, 0),
            ];
            foreach ($days as $idx => $d) {
                if ($d->isSameDay(Carbon::parse($row->day))) {
                    $grouped[$cat][$pid]['daily'][$idx] = (int) $row->qty;
                    break;
                }
            }
        }

        // Totales por categoría
        $totalsByCategory = collect($categories)->mapWithKeys(function ($cat) use ($grouped) {
            $sum = 0;
            if (!empty($grouped[$cat])) {
                foreach ($grouped[$cat] as $prod) {
                    $sum += array_sum($prod['daily']);
                }
            }
            return [$cat => $sum];
        });

        // Datos para el gráfico apilado
        $categoryChart = [
            'labels'   => $labels,
            'datasets' => $categories->map(fn ($cat) => [
                'label' => $cat,
                'data'  => $seriesByCat[$cat]->values(),
            ])->values(),
        ];

        return view('admin.analytics.index', [
            'today'            => $today,
            'week'             => $week,
            'month'            => $month,
            'dailySales'       => $dailySales,
            'weeklySales'      => $weeklySales,
            'monthlySales'     => $monthlySales,
            'topProducts'      => $topProducts,
            'topProductsChart' => $topProductsChart,
            'maxWeeklyUsd'     => $maxWeeklyUsd ?: 1,

            // NUEVO (categorías)
            'catLabels'        => $categoryChart['labels'],
            'catDatasets'      => $categoryChart['datasets'],
            'grouped'          => $grouped,
            'totalsByCategory' => $totalsByCategory,
        ]);
    }
}
