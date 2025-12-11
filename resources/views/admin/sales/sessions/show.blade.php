<x-app-layout>
  <x-slot name="header">
    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
      <div>
        <h2 class="text-xl font-semibold text-strong">Caja de {{ $session->user?->name ?? 'Sin asignar' }}</h2>
        <p class="text-sm text-subtle">Apertura: {{ optional($session->opened_at)->format('d/m/Y H:i') ?? 'N/D' }}</p>
      </div>
      <div class="flex items-center gap-2">
        <a href="{{ route('admin.sales.sessions.index', ['status' => $session->closed_at ? 'closed' : 'open']) }}" class="link-muted text-sm">Volver</a>
        @if ($session->closed_at)
          <a href="{{ route('admin.sales.sessions.pdf', $session) }}" class="btn-ghost text-sm">Descargar PDF</a>
        @endif
      </div>
    </div>
  </x-slot>

  <div class="mx-auto max-w-7xl space-y-6 py-8 sm:px-6 lg:px-8">
    @if (session('ok'))
      <div class="alert alert-success">{{ session('ok') }}</div>
    @endif
    @if (session('error'))
      <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    <div class="grid gap-4 md:grid-cols-3">
      <div class="surface-card space-y-3">
        <p class="text-xs font-semibold uppercase tracking-wide text-subtle">Estado</p>
        @if ($session->closed_at)
          <span class="badge badge-success">Cerrada</span>
          <p class="text-xs text-subtle">{{ $session->closed_at->format('d/m/Y H:i') }}</p>
        @else
          <span class="badge badge-info">Abierta</span>
        @endif
      </div>
      <div class="surface-card space-y-2">
        <p class="text-xs font-semibold uppercase tracking-wide text-subtle">Total USD</p>
        <p class="text-3xl font-semibold text-strong">${{ number_format($totals->usd ?? 0, 2) }}</p>
      </div>
      <div class="surface-card space-y-2">
        <p class="text-xs font-semibold uppercase tracking-wide text-subtle">Total Bs</p>
        <p class="text-3xl font-semibold text-strong">{{ number_format($totals->bs ?? 0, 2) }} Bs</p>
      </div>
    </div>

    @if (!$session->closed_at)
      <div class="surface-card space-y-4">
        <div>
          <h3 class="text-lg font-semibold text-strong">Cerrar caja</h3>
          <p class="mt-1 text-sm text-subtle">Confirma el cierre para bloquear nuevas ventas y registrar los totales.</p>
        </div>
        <form method="POST" action="{{ route('admin.sales.sessions.close', $session) }}" class="space-y-4">
          @csrf
          <div>
            <label class="form-label uppercase text-xs tracking-wide">Nota (opcional)</label>
            <textarea
              name="closing_note"
              rows="3"
              maxlength="500"
              class="form-control mt-1"
              placeholder="Observaciones del cierre"
            ></textarea>
          </div>
          <div class="flex items-center gap-3">
            <button class="btn-primary">Cerrar caja</button>
            <p class="text-xs text-subtle">El cierre actualizará los totales con las ventas registradas hasta ahora.</p>
          </div>
        </form>
      </div>
    @else
      <div class="surface-card space-y-4">
        <h3 class="text-lg font-semibold text-strong">Detalle del cierre</h3>
        <dl class="grid gap-2 text-sm text-subtle sm:grid-cols-2">
          <div class="flex justify-between">
            <dt>Cerrado por</dt>
            <dd class="text-strong">{{ $session->closer?->name ?? 'Administrador' }}</dd>
          </div>
          <div class="flex justify-between">
            <dt>Facturas incluidas</dt>
            <dd class="text-strong">{{ $totals->orders_count ?? 0 }}</dd>
          </div>
          @if ($session->closing_note)
            <div class="sm:col-span-2">
              <dt class="text-xs font-semibold uppercase tracking-wide text-subtle">Notas</dt>
              <dd class="mt-2 rounded-lg bg-[var(--bg-muted)] p-3 text-subtle">{{ $session->closing_note }}</dd>
            </div>
          @endif
        </dl>
      </div>
    @endif

    <div class="surface-card surface-card--flush">
      <div class="data-table-wrapper">
        <table class="data-table">
          <thead>
            <tr>
              <th>Factura</th>
              <th>Fecha</th>
              <th>Cliente</th>
              <th class="text-right">USD</th>
              <th class="text-right">Bs</th>
              <th>Pagos</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($session->orders as $order)
              <tr>
                <td class="font-semibold text-strong">{{ $order->number }}</td>
                <td class="text-subtle">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                <td class="text-strong">{{ $order->customer_name ?? 'Consumidor final' }}</td>
                <td class="text-right text-strong">${{ number_format($order->total_usd, 2) }}</td>
                <td class="text-right text-strong">{{ number_format($order->total_bs, 2) }} Bs</td>
                <td class="text-subtle">
                  @forelse ($order->payments as $payment)
                    <div class="text-xs">
                      {{ $payment->method_label }} -
                      {{ $payment->currency === 'USD' ? '$' . number_format($payment->amount_usd, 2) : number_format($payment->amount_bs, 2) . ' Bs' }}
                      @if($payment->reference)
                        <span class="text-tertiary">(Ref: {{ $payment->reference }})</span>
                      @endif
                    </div>
                  @empty
                    <span class="text-xs text-tertiary">Sin pagos registrados</span>
                  @endforelse
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="py-6 text-center text-subtle">No hay facturas asociadas a esta caja.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</x-app-layout>
