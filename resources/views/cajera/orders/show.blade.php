<x-app-layout>
  @php
    $orderTicketRoute = 'cajera.orders.ticket';
  @endphp
  <x-slot name="header">
    <div class="flex flex-wrap items-center justify-between gap-3">
      <div>
        <h2 class="font-semibold text-xl">Factura {{ $order->number }}</h2>
        <p class="text-sm text-gray-500">Emitida el {{ $order->created_at->format('d/m/Y H:i') }}</p>
        @if ($order->due_date)
          <p class="text-xs text-gray-400">Vence: {{ $order->due_date->format('d/m/Y') }}</p>
        @endif
      </div>
      <div class="flex items-center gap-2">
        <a href="{{ route('cajera.orders.create') }}" class="rounded-xl border border-gray-300 px-3 py-2 text-sm font-medium hover:bg-gray-50">Nueva venta</a>
        <a href="{{ route($orderTicketRoute, $order) }}" target="_blank" class="rounded-xl border border-indigo-200 px-3 py-2 text-sm font-medium text-indigo-600 hover:bg-indigo-50">Ticket</a>
        <button type="button" onclick="window.open('{{ route($orderTicketRoute, $order) }}', '_blank')"
                class="rounded-xl bg-indigo-600 px-3 py-2 text-sm font-medium text-white shadow hover:bg-indigo-700">
          Imprimir
        </button>
      </div>


    </div>
  </x-slot>

  <div class="py-8 max-w-4xl mx-auto sm:px-6 lg:px-8">
    @if (session('ok'))
      <div class="mb-6 rounded-xl bg-emerald-50 px-4 py-3 text-emerald-800 ring-1 ring-emerald-200">{{ session('ok') }}</div>
    @endif

    @if ($order->is_credit)
      <div class="mb-6 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
        <div class="flex items-center justify-between">
          <div>
            <p class="font-semibold">Venta a crédito</p>
            <p class="text-xs">Saldo pendiente: ${{ number_format($order->balance_usd, 2) }} ({{ number_format($order->balance_bs, 2) }} Bs)</p>
          </div>
          @if ($order->due_date)
            <span class="rounded-full bg-white px-3 py-1 text-xs font-semibold text-amber-700">Pago: {{ $order->due_date->format('d/m/Y') }}</span>
          @endif
        </div>
      </div>
    @endif

    @php
      $hasChangeReturn = ($order->change_usd ?? 0) > 0 || ($order->change_bs ?? 0) > 0;
      $hasChangeCredit = ($order->change_credit_usd ?? 0) > 0 || ($order->change_credit_bs ?? 0) > 0;
    @endphp
    <div class="space-y-6">
      <div class="rounded-xl bg-white p-6 shadow">
        <div class="grid gap-4 sm:grid-cols-2">
          <div>
            <h3 class="text-sm font-semibold text-gray-600">Cliente</h3>
            <p class="mt-1 text-sm text-gray-800">{{ $order->customer_name ?? 'Consumidor final' }}</p>
            @if ($order->customer_document)
              <p class="text-sm text-gray-600">CI/RIF: {{ $order->customer_document }}</p>
            @endif
            @if ($order->customer_phone)
              <p class="text-sm text-gray-600">Teléfono: {{ $order->customer_phone }}</p>
            @endif
            @if ($order->customer_email)
              <p class="text-sm text-gray-600">Correo: {{ $order->customer_email }}</p>
            @endif
            @if ($order->customer_address)
              <p class="text-sm text-gray-600">Dirección: {{ $order->customer_address }}</p>
            @endif
          </div>
          <div>
            <h3 class="text-sm font-semibold text-gray-600">Caja</h3>
            <p class="mt-1 text-sm text-gray-800">{{ $order->user?->name }}</p>
            <p class="text-sm text-gray-600">Tasa aplicada: {{ number_format($order->rate, 2) }} Bs/$</p>
            @if ($order->is_credit)
              <p class="mt-2 text-xs text-gray-500">Estado: {{ $order->credit_paid_at ? 'Pagado' : 'Pendiente' }}</p>
            @endif
          </div>
        </div>
        @if ($order->notes)
          <div class="mt-4 rounded-lg bg-gray-50 p-4 text-sm text-gray-700">
            <p class="font-medium text-gray-600">Notas:</p>
            <p>{{ $order->notes }}</p>
          </div>
        @endif
      </div>
      <div class="rounded-xl bg-white p-6 shadow">
        <h3 class="text-lg font-semibold text-gray-700">Detalle de productos</h3>
        <div class="mt-4 overflow-x-auto">
          <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600">
              <tr>
                <th class="px-3 py-2 text-left">Producto</th>
                <th class="px-3 py-2 text-center">Cantidad</th>
                <th class="px-3 py-2 text-right">P. Unit USD</th>
                <th class="px-3 py-2 text-right">P. Unit Bs</th>
                <th class="px-3 py-2 text-right">Total USD</th>
                <th class="px-3 py-2 text-right">Total Bs</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($order->items as $item)
                <tr class="border-t">
                  <td class="px-3 py-2 text-gray-800">
                    <div class="font-semibold">{{ $item->product_name }}</div>
                    @if ($item->product?->sku)
                      <div class="text-xs text-gray-500">SKU: {{ $item->product->sku }}</div>
                    @endif
                  </td>
                  <td class="px-3 py-2 text-center">{{ $item->quantity }}</td>
                  <td class="px-3 py-2 text-right">${{ number_format($item->unit_price_usd, 2) }}</td>
                  <td class="px-3 py-2 text-right">{{ number_format($item->unit_price_bs, 2) }} Bs</td>
                  <td class="px-3 py-2 text-right">${{ number_format($item->total_usd, 2) }}</td>
                  <td class="px-3 py-2 text-right">{{ number_format($item->total_bs, 2) }} Bs</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>

      <div class="grid gap-6 sm:grid-cols-2">
        <div class="rounded-xl bg-white p-6 shadow">
          <div class="flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-700">Pagos registrados</h3>
            @if ($order->is_credit)
              <span class="rounded-full bg-gray-100 px-3 py-1 text-xs text-gray-600">Venta a crédito</span>
            @endif
          </div>
          <ul class="mt-3 space-y-2 text-sm text-gray-700">
            @forelse ($order->payments as $payment)
              <li class="flex justify-between">
                <span>{{ $payment->method_label }} @if ($payment->reference) <span class="text-xs text-gray-500">(Ref: {{ $payment->reference }})</span>@endif</span>
                <span>
                  @if ($payment->currency === 'USD')
                    ${{ number_format($payment->amount_usd, 2) }}
                  @else
                    {{ number_format($payment->amount_bs, 2) }} Bs
                  @endif
                </span>
              </li>
            @empty
              <li class="text-sm text-gray-500">No hay pagos registrados.</li>
            @endforelse
            @if ($hasChangeReturn)
              <li class="flex justify-between text-xs text-amber-700">
                <span>Entrega en caja</span>
                <span>
                  @if ($order->change_usd > 0)
                    ${{ number_format($order->change_usd, 2) }}
                  @endif
                  @if ($order->change_usd > 0 && $order->change_bs > 0)
                     / 
                  @endif
                  @if ($order->change_bs > 0)
                    {{ number_format($order->change_bs, 2) }} Bs
                  @endif
                </span>
              </li>
            @endif
            @if ($hasChangeCredit)
              <li class="flex justify-between text-xs text-amber-700">
                <span>Saldo a favor</span>
                <span>
                  @if ($order->change_credit_usd > 0)
                    ${{ number_format($order->change_credit_usd, 2) }}
                  @endif
                  @if ($order->change_credit_usd > 0 && $order->change_credit_bs > 0)
                     / 
                  @endif
                  @if ($order->change_credit_bs > 0)
                    {{ number_format($order->change_credit_bs, 2) }} Bs
                  @endif
                </span>
              </li>
            @endif
          </ul>

        </div>
        <div class="rounded-xl bg-white p-6 shadow space-y-2">
          <h3 class="text-lg font-semibold text-gray-700">Totales</h3>
          <div class="flex justify-between text-sm text-gray-700">
            <span>Total USD</span>
            <span class="font-semibold">${{ number_format($order->total_usd, 2) }}</span>
          </div>
          <div class="flex justify-between text-sm text-gray-700">
            <span>Total Bs</span>
            <span class="font-semibold">{{ number_format($order->total_bs, 2) }} Bs</span>
          </div>
          <div class="flex justify-between text-sm text-gray-500">
            <span>Pagado USD</span>
            <span class="font-semibold">${{ number_format($order->paid_usd, 2) }}</span>
          </div>
          <div class="flex justify-between text-sm text-gray-500">
            <span>Pagado Bs</span>
            <span class="font-semibold">{{ number_format($order->paid_bs, 2) }} Bs</span>
          </div>
          @if ($hasChangeReturn || $hasChangeCredit)
            <div class="rounded-lg border border-dashed border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-700">
              <div class="flex items-center justify-between font-semibold text-sm">
                <span>Desglose de cambio</span>
              </div>
              <ul class="mt-1 space-y-1">
                @if ($hasChangeReturn)
                  <li class="flex justify-between">
                    <span>Entregado al cliente</span>
                    <span>
                      @if ($order->change_usd > 0)
                        ${{ number_format($order->change_usd, 2) }}
                      @endif
                      @if ($order->change_usd > 0 && $order->change_bs > 0)
                         / 
                      @endif
                      @if ($order->change_bs > 0)
                        {{ number_format($order->change_bs, 2) }} Bs
                      @endif
                    </span>
                  </li>
                @endif
                @if ($hasChangeCredit)
                  <li class="flex justify-between">
                    <span>Saldo a favor</span>
                    <span>
                      @if ($order->change_credit_usd > 0)
                        ${{ number_format($order->change_credit_usd, 2) }}
                      @endif
                      @if ($order->change_credit_usd > 0 && $order->change_credit_bs > 0)
                         / 
                      @endif
                      @if ($order->change_credit_bs > 0)
                        {{ number_format($order->change_credit_bs, 2) }} Bs
                      @endif
                    </span>
                  </li>
                @endif
              </ul>
              @if ($hasChangeCredit && $hasChangeReturn)
                <p class="mt-1">Una parte del cambio quedó registrada como saldo a favor.</p>
              @elseif ($hasChangeCredit)
                <p class="mt-1">El cliente decidió guardar el excedente como saldo a favor.</p>
              @else
                <p class="mt-1">Monto devuelto al cliente en caja.</p>
              @endif
            </div>
          @endif
          @if ($order->is_credit)
            <div class="flex justify-between text-sm text-amber-700">
              <span>Pendiente USD</span>
              <span class="font-semibold">${{ number_format($order->balance_usd, 2) }}</span>
            </div>
            <div class="flex justify-between text-sm text-amber-700">
              <span>Pendiente Bs</span>
              <span class="font-semibold">{{ number_format($order->balance_bs, 2) }} Bs</span>
            </div>
            @if ($order->whatsapp_url)
              <a href="{{ $order->whatsapp_url }}" target="_blank" rel="noopener"
                 class="mt-3 inline-flex items-center justify-center rounded-xl bg-emerald-600 px-4 py-2 text-sm font-medium text-white shadow hover:bg-emerald-700">
                Enviar recordatorio por WhatsApp
              </a>
            @endif
          @endif
        </div>
      </div>
    </div>
  </div>

  @if (session('credit_whatsapp_url'))
    <script>
      window.addEventListener('load', () => {
        const url = @json(session('credit_whatsapp_url'));
        if (url) {
          window.open(url, '_blank');
        }
      });
    </script>
  @endif
</x-app-layout>







