<x-app-layout>
  <x-slot name="header">
    <div class="flex flex-wrap items-center justify-between gap-3">
      <div>
        <h2 class="text-xl font-semibold text-strong">{{ $order->number }}</h2>
        <p class="text-sm text-subtle">Venta registrada el {{ $order->created_at->format('d/m/Y H:i') }}</p>
        @if ($order->due_date)
          <p class="text-xs text-tertiary">Vence: {{ $order->due_date->format('d/m/Y') }}</p>
        @endif
      </div>
      <div class="flex flex-wrap items-center gap-2">
        <a
          href="{{ route('admin.sales.credits.index', array_filter(['status' => $order->credit_paid_at ? 'paid' : 'pending'])) }}"
          class="btn-ghost text-sm"
        >
          Volver
        </a>
        @if ($order->whatsapp_url)
          <a
            href="{{ $order->whatsapp_url }}"
            target="_blank"
            rel="noopener"
            class="btn-success text-sm"
          >
            WhatsApp
          </a>
        @endif
      </div>
    </div>
  </x-slot>

  <div class="mx-auto max-w-5xl space-y-6 py-8 sm:px-6 lg:px-8">
    @if (session('ok'))
      <div class="alert alert-success">{{ session('ok') }}</div>
    @endif

    <div class="grid gap-6 sm:grid-cols-2">
      <div class="surface-card">
        <h3 class="text-sm font-semibold uppercase tracking-wide text-subtle">Datos del cliente</h3>
        <dl class="mt-3 space-y-1 text-sm text-subtle">
          <div><span class="text-strong">Nombre:</span> {{ $order->customer_name ?? 'Consumidor final' }}</div>
          @if ($order->customer_document)
            <div><span class="text-strong">Documento:</span> {{ $order->customer_document }}</div>
          @endif
          @if ($order->customer_phone)
            <div><span class="text-strong">Teléfono:</span> {{ $order->customer_phone }}</div>
          @endif
          @if ($order->customer_email)
            <div><span class="text-strong">Correo:</span> {{ $order->customer_email }}</div>
          @endif
          @if ($order->customer_address)
            <div><span class="text-strong">Dirección:</span> {{ $order->customer_address }}</div>
          @endif
        </dl>
      </div>
      <div class="surface-card">
        <h3 class="text-sm font-semibold uppercase tracking-wide text-subtle">Resumen del crédito</h3>
        <dl class="mt-3 space-y-2 text-sm text-subtle">
          <div class="flex justify-between">
            <span>Total USD</span>
            <span class="text-strong">${{ number_format($order->total_usd, 2) }}</span>
          </div>
          <div class="flex justify-between">
            <span>Total Bs</span>
            <span class="text-strong">{{ number_format($order->total_bs, 2) }} Bs</span>
          </div>
          <div class="flex justify-between">
            <span>Registrado por</span>
            <span>{{ $order->user?->name }}</span>
          </div>
          <div class="flex items-center justify-between">
            <span>Estado</span>
            <span class="badge {{ $order->credit_paid_at ? 'badge-success' : 'badge-warning' }}">
              {{ $order->credit_paid_at ? 'Pagado' : 'Pendiente' }}
            </span>
          </div>
          @if ($order->credit_paid_at)
            <div class="flex justify-between">
              <span>Cancelado el</span>
              <span>{{ $order->credit_paid_at->format('d/m/Y H:i') }}</span>
            </div>
            <div class="flex justify-between">
              <span>Registrado por</span>
              <span>{{ $order->creditCloser?->name ?? 'Administrador' }}</span>
            </div>
          @endif
        </dl>
      </div>
    </div>

    <div class="surface-card surface-card--flush">
      <h3 class="px-6 pt-6 text-lg font-semibold text-strong">Productos</h3>
      <div class="data-table-wrapper">
        <table class="data-table">
          <thead>
            <tr>
              <th>Producto</th>
              <th class="text-center">Cantidad</th>
              <th class="text-right">P. Unit USD</th>
              <th class="text-right">P. Unit Bs</th>
              <th class="text-right">Total USD</th>
              <th class="text-right">Total Bs</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($order->items as $item)
              <tr>
                <td>
                  <div class="font-semibold text-strong">{{ $item->product_name }}</div>
                  @if ($item->product?->sku)
                    <div class="text-xs text-tertiary">SKU: {{ $item->product->sku }}</div>
                  @endif
                </td>
                <td class="text-center text-subtle">{{ $item->quantity }}</td>
                <td class="text-right text-subtle">${{ number_format($item->unit_price_usd, 2) }}</td>
                <td class="text-right text-subtle">{{ number_format($item->unit_price_bs, 2) }} Bs</td>
                <td class="text-right text-strong">${{ number_format($item->total_usd, 2) }}</td>
                <td class="text-right text-strong">{{ number_format($item->total_bs, 2) }} Bs</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>

    <div class="grid gap-6 sm:grid-cols-2">
      <div class="surface-card">
        <h3 class="text-lg font-semibold text-strong">Pagos registrados</h3>
        <ul class="mt-3 space-y-2 text-sm text-subtle">
          @forelse ($order->payments as $payment)
            <li class="flex justify-between">
              <span>
                {{ $payment->method_label }}
                @if ($payment->reference)
                  <span class="text-xs text-tertiary">(Ref: {{ $payment->reference }})</span>
                @endif
              </span>
              <span class="text-strong">
                @if ($payment->currency === 'USD')
                  ${{ number_format($payment->amount_usd, 2) }}
                @else
                  {{ number_format($payment->amount_bs, 2) }} Bs
                @endif
              </span>
            </li>
          @empty
            <li class="text-sm text-tertiary">No hay pagos registrados.</li>
          @endforelse
        </ul>
      </div>
      <div class="surface-card space-y-2">
        <h3 class="text-lg font-semibold text-strong">Totales</h3>
        <div class="flex justify-between text-sm text-subtle">
          <span>Total USD</span>
          <span class="text-strong">${{ number_format($order->total_usd, 2) }}</span>
        </div>
        <div class="flex justify-between text-sm text-subtle">
          <span>Total Bs</span>
          <span class="text-strong">{{ number_format($order->total_bs, 2) }} Bs</span>
        </div>
        <div class="flex items-center justify-between text-sm text-subtle">
          <span>Pendiente USD</span>
          <span class="badge badge-warning">${{ number_format($order->balance_usd, 2) }}</span>
        </div>
        <div class="flex items-center justify-between text-sm text-subtle">
          <span>Pendiente Bs</span>
          <span class="badge badge-warning">{{ number_format($order->balance_bs, 2) }} Bs</span>
        </div>
      </div>
    </div>

    @if (!$order->credit_paid_at)
      <div class="surface-card space-y-4">
        <div>
          <h3 class="text-lg font-semibold text-strong">Marcar como pagado</h3>
          <p class="mt-1 text-sm text-subtle">El registro quedará cerrado y se indicará quien lo marco como pagado.</p>
        </div>
        <form method="POST" action="{{ route('admin.sales.credits.close', $order) }}" class="space-y-4">
          @csrf
          <div>
            <label class="form-label uppercase text-xs tracking-wide">Nota (opcional)</label>
            <textarea
              name="note"
              rows="3"
              maxlength="500"
              class="form-control mt-1"
              placeholder="Ej: pago confirmado en efectivo"
            ></textarea>
          </div>
          <button class="btn-success">Confirmar pago</button>
        </form>
      </div>
    @elseif($order->credit_paid_note)
      <div class="surface-card">
        <h3 class="text-lg font-semibold text-strong">Notas del cierre</h3>
        <p class="mt-2 text-sm text-subtle">{{ $order->credit_paid_note }}</p>
      </div>
    @endif
  </div>
</x-app-layout>
