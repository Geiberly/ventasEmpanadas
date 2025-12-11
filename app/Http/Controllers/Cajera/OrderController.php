<?php

namespace App\Http\Controllers\Cajera;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cajera\StoreOrderRequest;
use App\Models\CashierSession;
use App\Models\Order;
use App\Models\OrderPayment;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function create()
    {
        $products = Product::query()
            ->where('active', true)
            ->where(function ($query) {
                $query->where('unlimited_stock', true)
                      ->orWhere('stock', '>', 0);
            })
            ->orderBy('name')
            ->get();

        $rate = Setting::usdRate();

        return view('cajera.orders.create', [
            'products' => $products,
            'rate'     => $rate,
            'methods'  => OrderPayment::METHODS,
        ]);
    }

    public function store(StoreOrderRequest $request)
    {
        $data    = $request->validated();
        $draftId = $request->input('draft_id');
        $rate    = Setting::usdRate();
        $safeRate = max($rate, 0.000001);
        $user    = $request->user();
        $isCredit = (bool) ($data['is_credit'] ?? false);

        // Métodos de vuelto
        $changeReturnUsdMethod = $request->input('change_return_usd_method');
        $changeReturnBsMethod  = $request->input('change_return_bs_method');

        // Pagos
        $payments = collect($data['payments'] ?? [])->map(function (array $payment) use ($safeRate) {
            $method     = $payment['method'];
            $definition = OrderPayment::METHODS[$method] ?? null;

            if (!$definition) {
                throw ValidationException::withMessages(['payments' => 'Método de pago inválido.']);
            }

            if ($definition['currency'] === 'USD') {
                $amountUsd = round((float) ($payment['amount_usd'] ?? 0), 4);
                if ($amountUsd <= 0) {
                    throw ValidationException::withMessages(['payments' => 'Debes indicar el monto en USD para este método.']);
                }
                $amountBs  = round($amountUsd * $safeRate, 2);
            } else {
                $amountBs  = round((float) ($payment['amount_bs'] ?? 0), 2);
                if ($amountBs <= 0) {
                    throw ValidationException::withMessages(['payments' => 'Debes indicar el monto en bolívares para este método.']);
                }
                $amountUsd = round($amountBs / $safeRate, 4);
            }

            return [
                'method'     => $method,
                'amount_usd' => $amountUsd,
                'amount_bs'  => $amountBs,
                'reference'  => $payment['reference'] ?? null,
            ];
        });

        // Vuelto / crédito
        $changeOption          = $isCredit ? 'credit' : ($data['change_option'] ?? 'return');
        $changeReturnUsdInput  = round((float) ($data['change_return_usd'] ?? 0), 2);
        $changeReturnBsInput   = round((float) ($data['change_return_bs'] ?? 0), 2);
        $changeCreditUsdInput  = round((float) ($data['change_credit_usd'] ?? 0), 2);
        $changeCreditBsInput   = round((float) ($data['change_credit_bs'] ?? 0), 2);

        // 🆕 Verifica si existe columna para snapshot de costo
        $captureCostAtSale = Schema::hasColumn('order_items', 'cost_usd_at_sale');

        $order = DB::transaction(function () use (
            $data, $rate, $safeRate, $user, $payments, $isCredit, $changeOption,
            $changeReturnUsdInput, $changeReturnBsInput, $changeCreditUsdInput, $changeCreditBsInput,
            $changeReturnUsdMethod, $changeReturnBsMethod, $captureCostAtSale
        ) {
            $items = collect($data['items'])->map(function (array $item) use ($rate, $captureCostAtSale) {
                $product = Product::query()->lockForUpdate()->find($item['product_id']);
                if (!$product || !$product->active) {
                    throw ValidationException::withMessages(['items' => 'Uno de los productos no está disponible.']);
                }

                $quantity = (int) $item['quantity'];
                if (!$product->unlimited_stock && $product->stock < $quantity) {
                    throw ValidationException::withMessages(['items' => "Stock insuficiente para {$product->name}."]);
                }

                // Usa el precio con toda su precisión para evitar desfases al multiplicar
                $unitUsdRaw = (float) $product->price_usd;
                $unitUsd    = round($unitUsdRaw, 2);
                $unitBs     = round($unitUsdRaw * $rate, 2);

                // 🧾 Captura costo de producción actual
                $prodCost = 0.0;
                if ($captureCostAtSale && method_exists($product, 'productionCostUsd')) {
                    $prodCost = (float) $product->productionCostUsd();
                }

                $payload = [
                    'product_id'       => $product->id,
                    'product_name'     => $product->name,
                    'quantity'         => $quantity,
                    'unit_price_usd'   => $unitUsd,
                    'unit_price_bs'    => $unitBs,
                    'total_usd'        => round($unitUsdRaw * $quantity, 2),
                    'total_bs'         => round($unitUsdRaw * $rate * $quantity, 2),
                ];

                if ($captureCostAtSale) {
                    $payload['cost_usd_at_sale'] = $prodCost; // ✅ snapshot del costo
                }

                return [
                    'product' => $product,
                    'payload' => $payload,
                ];
            });

            if ($items->isEmpty()) {
                throw ValidationException::withMessages(['items' => 'Debes agregar al menos un producto.']);
            }

            $totalUsd = round($items->sum(fn($it) => $it['payload']['total_usd']), 2);
            $totalBs  = round($items->sum(fn($it) => $it['payload']['total_bs']), 2);
            $paidUsd  = round($payments->sum('amount_usd'), 2);
            $paidBs   = round($payments->sum('amount_bs'), 2);
            $usdTolerance = 0.01;
            $bsTolerance  = max(round($rate * $usdTolerance, 2), 0.01);
            $isBsBalanced = abs($paidBs - $totalBs) <= $bsTolerance;

            $changeReturnUsd = $changeReturnBs = $changeCreditUsd = $changeCreditBs = 0.0;

            if ($isCredit) {
                $changeCreditUsd = max(0, round($totalUsd - $paidUsd, 2));
                $changeCreditBs  = round($changeCreditUsd * $rate, 2);
            } else {
                $hasEnoughUsd = ($paidUsd + $usdTolerance) >= $totalUsd;
                $hasEnoughBs  = ($paidBs + $bsTolerance) >= $totalBs;
                if (!$hasEnoughUsd && !$hasEnoughBs) {
                    throw ValidationException::withMessages(['payments' => 'El total pagado es insuficiente.']);
                }

                $changeDueUsd = 0.0;
                if (!$isBsBalanced) {
                    $changeDueUsd = max(0, round($paidUsd - $totalUsd, 2));
                    if ($changeDueUsd <= 0 && $paidBs > $totalBs + $bsTolerance) {
                        $changeDueUsd = round(($paidBs - $totalBs) / $safeRate, 2);
                    }
                }

                if ($changeDueUsd > 0) {
                    $breakdownUsd = round(
                        ($changeReturnUsdInput ?? 0)
                        + (($changeReturnBsInput ?? 0) / $safeRate)
                        + ($changeCreditUsdInput ?? 0)
                        + (($changeCreditBsInput ?? 0) / $safeRate),
                        2
                    );

                    if (abs($breakdownUsd - $changeDueUsd) > 0.01) {
                        throw ValidationException::withMessages([
                            'change_return_usd' => 'La distribución del vuelto no coincide con el cambio debido.',
                        ]);
                    }
                }

                $changeReturnUsd = $changeReturnUsdInput;
                $changeReturnBs  = $changeReturnBsInput;
                $changeCreditUsd = $changeCreditUsdInput;
                $changeCreditBs  = $changeCreditBsInput;
            }

            $session = CashierSession::firstOrCreate(
                ['user_id' => $user->id, 'closed_at' => null],
                ['opened_at' => now()]
            );

            $order = Order::create([
                'number'                 => 'F' . now()->format('ymdHis') . random_int(10, 99),
                'user_id'                => $user->id,
                'cashier_session_id'     => $session->id,
                'customer_name'          => $data['customer_name'] ?? null,
                'customer_document'      => $data['customer_document'] ?? null,
                'customer_phone'         => $data['customer_phone'] ?? null,
                'customer_address'       => $data['customer_address'] ?? null,
                'customer_email'         => $data['customer_email'] ?? null,
                'rate'                   => $rate,
                'total_usd'              => $totalUsd,
                'total_bs'               => $totalBs,
                'notes'                  => $data['notes'] ?? null,
                'is_credit'              => $isCredit,
                'due_date'               => $data['due_date'] ?? null,
                'change_return_usd'      => $changeReturnUsd,
                'change_return_bs'       => $changeReturnBs,
                'change_credit_usd'      => $changeCreditUsd,
                'change_credit_bs'       => $changeCreditBs,
                'change_option'          => $changeOption,
                'change_return_usd_method' => $changeReturnUsdMethod,
                'change_return_bs_method'  => $changeReturnBsMethod,
            ]);

            // 🧾 Crea los items (ahora con snapshot del costo)
            $order->items()->createMany($items->pluck('payload')->all());

            // Pagos
            if ($payments->isNotEmpty()) {
                $order->payments()->createMany($payments->all());
            }

            // Si es crédito, registra el saldo a favor
            if ($order->is_credit && $order->change_credit_usd > 0) {
                $order->payments()->create([
                    'method'     => 'credit',
                    'amount_usd' => $order->change_credit_usd,
                    'amount_bs'  => $order->change_credit_bs,
                    'reference'  => 'VENTA A CRÉDITO',
                ]);
            }

            // Descontar stock
            foreach ($items as $item) {
                if (!$item['product']->unlimited_stock) {
                    $item['product']->decrement('stock', $item['payload']['quantity']);
                }
            }

            // Guardar/actualizar cliente
            if (!empty($data['customer_document_number'])) {
                Customer::updateOrCreate(
                    [
                        'document_type'   => (string) $data['customer_document_type'],
                        'document_number' => (string) $data['customer_document_number'],
                    ],
                    [
                        'name'    => $data['customer_name'],
                        'phone'   => $data['customer_phone'],
                        'address' => $data['customer_address'],
                        'email'   => $data['customer_email'],
                    ]
                );
            }

            return $order;
        });

        $order->load(['items', 'payments']);
        $ticketUrl = route('cajera.orders.ticket', $order);

        return redirect()
            ->route('cajera.orders.create', ['draft_cleared' => $draftId])
            ->with('ok', $isCredit ? 'Venta a crédito registrada.' : 'Factura generada con éxito.')
            ->with('ticket_url', $ticketUrl)
            ->with('order_id', $order->id);
    }

    public function show(Request $request, Order $order)
    {
        $user = $request->user();
        if ($order->user_id !== $user->id && !$user->hasRole('administrador')) {
            abort(403);
        }
        $order->loadMissing(['items.product', 'payments', 'user']);
        return view('cajera.orders.show', compact('order'));
    }

    public function ticket(Request $request, Order $order)
    {
        $user = $request->user();
        if ($order->user_id !== $user->id && !$user->hasRole('administrador')) {
            abort(403);
        }
        $order->loadMissing(['items.product', 'payments', 'user']);
        return view('cajera.orders.ticket', compact('order'));
    }
}
