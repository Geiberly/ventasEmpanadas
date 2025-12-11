<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CashierSession;
use App\Models\OrderPayment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;

class CashierSessionController extends Controller
{
    // Las funciones index(), show() y close() se mantienen igual.
    public function index(Request $request)
    {
        $status = $request->input('status', 'open');
        $userId = $request->input('user_id');
        $from   = $request->input('from');
        $to     = $request->input('to');

        $query = CashierSession::query()->with('user');

        if ($status === 'closed') {
            $query->whereNotNull('closed_at');
        } else {
            $query->whereNull('closed_at');
            $status = 'open';
        }

        if ($userId) {
            $query->where('user_id', $userId);
        }
        if ($from) {
            $query->whereDate('opened_at', '>=', $from);
        }
        if ($to) {
            $query->whereDate('opened_at', '<=', $to);
        }

        // ✅ SUMMARY: sumar desde ORDERS para que funcione en cajas abiertas y cerradas
        $sessionIdsSub = (clone $query)->select('id'); // subconsulta
        $summary = \App\Models\Order::query()
            ->whereIn('cashier_session_id', $sessionIdsSub)
            ->selectRaw('COALESCE(SUM(total_usd),0) as usd, COALESCE(SUM(total_bs),0) as bs, COUNT(*) as orders_count')
            ->first();

        // ✅ LISTA: traer totales por sesión desde ORDERS (withSum/withCount)
        $sessions = $query
            ->withCount('orders') // ->orders_count
            ->withSum('orders as orders_total_usd', 'total_usd')
            ->withSum('orders as orders_total_bs', 'total_bs')
            ->orderByDesc('opened_at')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $cashiers = User::role('cajera', 'cajera')
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('admin.sales.sessions.index', [
            'sessions' => $sessions,
            'summary'  => $summary,
            'filters'  => [
                'status'  => $status,
                'user_id' => $userId,
                'from'    => $from,
                'to'      => $to,
            ],
            'cashiers' => $cashiers,
        ]);
    }

    public function show(CashierSession $session)
    {
        $session->load([
            'user',
            'closer',
            'orders' => fn($q) => $q->orderBy('created_at'),
            'orders.user',
            'orders.payments',
        ]);

        $totals = $session->orders()
            ->selectRaw('COALESCE(SUM(total_usd),0) as usd, COALESCE(SUM(total_bs),0) as bs, COUNT(*) as orders_count')
            ->first();

        return view('admin.sales.sessions.show', [
            'session' => $session,
            'totals' => $totals,
        ]);
    }

    public function close(Request $request, CashierSession $session)
    {
        if ($session->closed_at) {
            return Redirect::route('admin.sales.sessions.show', $session)
                ->with('error', 'Esta caja ya fue cerrada.');
        }

        $data = $request->validate([
            'closing_note' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($session, $request, $data) {
            $totals = $session->orders()
                ->selectRaw('COALESCE(SUM(total_usd),0) as usd, COALESCE(SUM(total_bs),0) as bs, COUNT(*) as orders_count')
                ->first();

            $session->forceFill([
                'closed_at' => now(),
                'closed_by' => $request->user()->id,
                'closing_note' => $data['closing_note'] ?? null,
                'total_usd' => round($totals->usd ?? 0, 2),
                'total_bs' => round($totals->bs ?? 0, 2),
                'orders_count' => (int) ($totals->orders_count ?? 0),
            ])->save();
        });

        return Redirect::route('admin.sales.sessions.show', $session)
            ->with('ok', 'Caja cerrada correctamente.');
    }

    public function pdf(CashierSession $session)
    {
        if (!class_exists('Barryvdh\\DomPDF\\Facade\\Pdf')) {
            return Redirect::route('admin.sales.sessions.show', $session)->with('error', 'Instala barryvdh/laravel-dompdf para generar el PDF.');
        }

        if (!$session->closed_at) {
            return Redirect::route('admin.sales.sessions.show', $session)->with('error', 'Debes cerrar la caja antes de generar el PDF.');
        }

        $session->load([
            'user',
            'closer',
            'orders' => fn($q) => $q->orderBy('created_at'),
            'orders.payments',
        ]);

        $totals = $session->orders()
            ->selectRaw('COALESCE(SUM(total_usd),0) as usd, COALESCE(SUM(total_bs),0) as bs, COUNT(*) as orders_count')
            ->first();

        $methodCurrencyMap = collect(OrderPayment::METHODS)->mapWithKeys(fn($d, $k) => [$k => $d['currency']])->all();
        $methodLabels      = collect(OrderPayment::METHODS)->mapWithKeys(fn($d, $k) => [$k => $d['label']])->all();

        // Inicializa resumen bruto por método
        $summary = [];
        foreach (array_keys(OrderPayment::METHODS) as $key) {
            $summary[$key] = ['usd' => 0.0, 'bs' => 0.0];
        }

        // Suma pagos por método (bruto)
        $payments = DB::table('order_payments as op')
            ->join('orders as o', 'op.order_id', '=', 'o.id')
            ->where('o.cashier_session_id', $session->id)
            ->select('op.method', 'op.amount_usd', 'op.amount_bs')
            ->get();

        foreach ($payments as $p) {
            if (empty($p->method) || !isset($summary[$p->method])) continue;
            $currency = $methodCurrencyMap[$p->method] ?? null;
            if ($currency === 'USD') $summary[$p->method]['usd'] += (float)$p->amount_usd;
            elseif ($currency === 'VES') $summary[$p->method]['bs'] += (float)$p->amount_bs;
        }

        // Total de vuelto (para otras filas informativas)
        $totalChange = ['usd' => 0.0, 'bs' => 0.0];
        foreach ($session->orders as $order) {
            if ($order->change_return_usd > 0) $totalChange['usd'] += (float)$order->change_return_usd;
            if ($order->change_return_bs  > 0) $totalChange['bs']  += (float)$order->change_return_bs;
        }

        // ===== NUEVO: Resumen NETO por método (resta el vuelto del método seleccionado) =====
        $summaryNet = $summary; // copia
        foreach ($session->orders as $order) {
            // USD
            if (
                ($order->change_return_usd ?? 0) > 0 &&
                !empty($order->change_return_usd_method) &&
                isset($summaryNet[$order->change_return_usd_method])
            ) {
                $summaryNet[$order->change_return_usd_method]['usd'] =
                    round(max(0.0, $summaryNet[$order->change_return_usd_method]['usd'] - (float)$order->change_return_usd), 2);
            }
            // Bs
            if (
                ($order->change_return_bs ?? 0) > 0 &&
                !empty($order->change_return_bs_method) &&
                isset($summaryNet[$order->change_return_bs_method])
            ) {
                $summaryNet[$order->change_return_bs_method]['bs'] =
                    round(max(0.0, $summaryNet[$order->change_return_bs_method]['bs'] - (float)$order->change_return_bs), 2);
            }
        }

        // Totales “caja neta” (solo métodos distintos a crédito)
        $sumUsd = collect($summaryNet)->except('credit')->sum('usd');
        $sumBs  = collect($summaryNet)->except('credit')->sum('bs');

        $netInCash = [
            'usd' => round($sumUsd, 2),
            'bs'  => round($sumBs,  2),
        ];

        // Totales por métodos (neto) incluyendo “Crédito (pendiente)”
        $totalByMethodsNet = [
            'usd' => round(collect($summaryNet)->sum('usd'), 2),
            'bs'  => round(collect($summaryNet)->sum('bs'),  2),
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.sales.sessions.pdf', [
            'session'            => $session,
            'totals'             => $totals,
            'summary'            => $summary,      // bruto (por si lo quieres mostrar en otra sección)
            'summaryNet'         => $summaryNet,   // *** usar este en la tabla de métodos ***
            'totalChange'        => $totalChange,
            'netInCash'          => $netInCash,
            'totalByMethodsNet'  => $totalByMethodsNet,
            'methodLabels'       => $methodLabels,
        ])->setPaper('a4');

        $filename = sprintf(
            'cierre-%s-%s.pdf',
            str($session->user?->name ?? 'cajera')->slug('-'),
            $session->closed_at?->format('Ymd_His') ?? now()->format('Ymd_His')
        );

        return $pdf->download($filename);
    }
}
