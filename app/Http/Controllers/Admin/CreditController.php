<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CreditController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status', 'pending');
        $search = $request->input('q');

        $baseQuery = Order::query()
            ->with(['user'])
            ->where('is_credit', true);

        if ($status === 'paid') {
            $baseQuery->whereNotNull('credit_paid_at');
        } else {
            $status = 'pending';
            $baseQuery->whereNull('credit_paid_at');
        }

        if ($search) {
            $baseQuery->where(function ($q) use ($search) {
                $like = '%' . $search . '%';
                $q->where('customer_name', 'ilike', $like)
                    ->orWhere('customer_document', 'ilike', $like)
                    ->orWhere('customer_phone', 'ilike', $like)
                    ->orWhere('customer_email', 'ilike', $like);
            });
        }

        $summary = (clone $baseQuery)
            ->selectRaw('COALESCE(SUM(total_usd),0) as total_usd, COALESCE(SUM(total_bs),0) as total_bs, COUNT(*) as total_orders')
            ->first();

        $credits = $baseQuery
            ->orderByDesc('created_at')
            ->with(['payments'])
            ->paginate(15)
            ->withQueryString();

        return view('admin.sales.credits.index', [
            'credits' => $credits,
            'summary' => $summary,
            'filters' => [
                'status' => $status,
                'q' => $search,
            ],
        ]);
    }

    public function show(Order $order)
    {
        abort_if(!$order->is_credit, 404);

        $order->load(['items.product', 'payments', 'user', 'creditCloser']);

        return view('admin.sales.credits.show', compact('order'));
    }

    public function close(Request $request, Order $order)
    {
        abort_if(!$order->is_credit, 404);

        if ($order->credit_paid_at) {
            return redirect()
                ->route('admin.sales.credits.show', $order)
                ->with('ok', 'El crédito ya está marcado como pagado.');
        }

        $data = $request->validate([
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($order, $request, $data) {
            $order->forceFill([
                'credit_paid_at' => now(),
                'credit_paid_by' => $request->user()->id,
                'credit_paid_note' => $data['note'] ?? null,
            ])->save();
        });

        return redirect()
            ->route('admin.sales.credits.show', $order)
            ->with('ok', 'Crédito marcado como pagado.');
    }
}