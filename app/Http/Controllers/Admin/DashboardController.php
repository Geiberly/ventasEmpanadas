<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $now = Carbon::now();
        $today     = $now->copy()->startOfDay();
        $weekStart = $now->copy()->startOfWeek();
        $monthStart = $now->copy()->startOfMonth();

        // KPIs: hoy / semana / mes
        $salesToday = Order::selectRaw('COALESCE(SUM(total_usd),0) as usd, COALESCE(SUM(total_bs),0) as bs, COUNT(*) as orders')
            ->whereBetween('created_at', [$today, $today->copy()->endOfDay()])
            ->first();

        $salesWeek = Order::selectRaw('COALESCE(SUM(total_usd),0) as usd, COALESCE(SUM(total_bs),0) as bs, COUNT(*) as orders')
            ->where('created_at', '>=', $weekStart)
            ->first();

        $salesMonth = Order::selectRaw('COALESCE(SUM(total_usd),0) as usd, COALESCE(SUM(total_bs),0) as bs, COUNT(*) as orders')
            ->where('created_at', '>=', $monthStart)
            ->first();

        // Tendencia semanal (últimas 8 semanas)
        $weeklySales = Order::selectRaw("date_trunc('week', created_at) as week_start, SUM(total_usd) as total_usd, SUM(total_bs) as total_bs, COUNT(*) as orders")
            ->where('created_at', '>=', $now->copy()->subWeeks(8)->startOfWeek())
            ->groupByRaw("date_trunc('week', created_at)")
            ->orderByRaw("date_trunc('week', created_at)")
            ->get()
            ->map(function ($row) {
                $weekStart = Carbon::parse($row->week_start)->startOfDay();
                $weekEnd   = $weekStart->copy()->endOfWeek();

                return [
                    'start'      => $weekStart,
                    'end'        => $weekEnd,
                    'label'      => 'Semana ' . $weekStart->isoWeek . ' (' . $weekStart->format('d M') . ' - ' . $weekEnd->format('d M') . ')',
                    'total_usd'  => (float) $row->total_usd,
                    'total_bs'   => (float) $row->total_bs,
                    'orders'     => (int) $row->orders,
                ];
            });

        $maxWeeklyUsd = max($weeklySales->pluck('total_usd')->all() ?: [0]);

        // Top productos (más vendidos)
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

        // Productos con menor rotación (pero con ventas > 0)
        $lowProducts = OrderItem::select(
            'product_id',
            'product_name',
            DB::raw('SUM(quantity) as total_quantity'),
            DB::raw('SUM(total_usd) as total_usd')
        )
            ->groupBy('product_id', 'product_name')
            ->havingRaw('SUM(quantity) > 0')
            ->orderBy(DB::raw('SUM(quantity)')) // ascendente
            ->limit(5)
            ->get();
        // ==== COSTEO & GANANCIAS (usa recetas/ingredientes) ====
        $todayFrom = $today;
        $todayTo   = $today->copy()->endOfDay();
        $weekFrom  = $weekStart;
        $weekTo    = Carbon::now()->endOfWeek();

        // Si aún no has corrido las migraciones de costeo, evita errores:
        $hasIngredients = DB::getSchemaBuilder()->hasTable('ingredients') &&
            DB::getSchemaBuilder()->hasTable('product_ingredients');

        // Ingresos (ya los tienes por $salesToday/$salesWeek)
        $revenueTodayUsd = (float) ($salesToday->usd ?? 0);
        $revenueWeekUsd  = (float) ($salesWeek->usd ?? 0);

        $cogsTodayUsd = 0.0;
        $cogsWeekUsd  = 0.0;

        if ($hasIngredients) {
            // Trae items con producto + ingredientes para calcular costo de producción
            $itemsToday = OrderItem::with(['product.ingredients'])
                ->whereBetween('created_at', [$todayFrom, $todayTo])
                ->get();

            $itemsWeek = OrderItem::with(['product.ingredients'])
                ->whereBetween('created_at', [$weekFrom, $weekTo])
                ->get();

            // Función de COGS a partir de OrderItem -> product->productionCostUsd()
            $cogsFromItems = function ($items) {
                return $items->sum(function ($it) {
                    $prod = $it->product;
                    if (!$prod) return 0.0;
                    // productionCostUsd() debe usar ingredientes vigentes (lo agregamos en Product)
                    $unitCost = (float) $prod->productionCostUsd();
                    return $unitCost * (float) $it->quantity;
                });
            };

            $cogsTodayUsd = (float) $cogsFromItems($itemsToday);
            $cogsWeekUsd  = (float) $cogsFromItems($itemsWeek);
        }

        // Utilidad y márgenes
        $grossTodayUsd  = $revenueTodayUsd - $cogsTodayUsd;
        $grossWeekUsd   = $revenueWeekUsd  - $cogsWeekUsd;

        $marginTodayPct = $revenueTodayUsd > 0
            ? round(($grossTodayUsd / $revenueTodayUsd) * 100, 2) : 0.0;

        $marginWeekPct  = $revenueWeekUsd > 0
            ? round(($grossWeekUsd / $revenueWeekUsd) * 100, 2) : 0.0;


        return view('admin.dashboard', [
            'salesToday'   => $salesToday,
            'salesWeek'    => $salesWeek,
            'salesMonth'   => $salesMonth,
            'weeklySales'  => $weeklySales,
            'maxWeeklyUsd' => $maxWeeklyUsd ?: 1,
            'topProducts'  => $topProducts,
            'lowProducts'  => $lowProducts,

            // NUEVAS variables para el Blade:
            'revenueTodayUsd' => $revenueTodayUsd,
            'cogsTodayUsd'    => $cogsTodayUsd,
            'grossTodayUsd'   => $grossTodayUsd,
            'marginTodayPct'  => $marginTodayPct,

            'revenueWeekUsd'  => $revenueWeekUsd,
            'cogsWeekUsd'     => $cogsWeekUsd,
            'grossWeekUsd'    => $grossWeekUsd,
            'marginWeekPct'   => $marginWeekPct,
        ]);
    }
}
