<x-app-layout>
  <x-slot name="header">
    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
      <div>
        <h2 class="text-xl font-semibold text-strong">Deudas pendientes</h2>
        <p class="text-sm text-subtle">Ventas a crédito registradas por las cajeras.</p>
      </div>
      <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.sales.sessions.index') }}" class="btn-ghost text-sm">Cajas</a>
        <a href="{{ route('admin.sales.credits.index', ['status' => 'pending']) }}" class="btn-primary text-sm">Pendientes</a>
      </div>
    </div>
  </x-slot>

  <div class="mx-auto max-w-7xl space-y-6 py-8 sm:px-6 lg:px-8">
    @if (session('ok'))
      <div class="alert alert-success">{{ session('ok') }}</div>
    @endif

    <div class="surface-card">
      <form method="GET" class="grid gap-4 sm:grid-cols-5">
        <div>
          <label class="form-label uppercase text-xs tracking-wide">Estado</label>
          <select name="status" class="form-control mt-1">
            <option value="pending" @selected(($filters['status'] ?? 'pending') === 'pending')>Pendientes</option>
            <option value="paid" @selected(($filters['status'] ?? 'pending') === 'paid')>Pagadas</option>
          </select>
        </div>
        <div class="sm:col-span-3">
          <label class="form-label uppercase text-xs tracking-wide">Buscar</label>
          <input
            type="text"
            name="q"
            value="{{ $filters['q'] ?? '' }}"
            placeholder="Nombre, documento, teléfono o correo"
            class="form-control mt-1"
          >
        </div>
        <div class="flex items-end">
          <button class="btn-primary w-full">Filtrar</button>
        </div>
      </form>
    </div>

    <div class="grid gap-4 sm:grid-cols-3">
      <div class="surface-card space-y-2">
        <p class="text-xs font-semibold uppercase tracking-wide text-subtle">Total USD</p>
        <p class="text-3xl font-semibold text-strong">${{ number_format($summary->total_usd ?? 0, 2) }}</p>
      </div>
      <div class="surface-card space-y-2">
        <p class="text-xs font-semibold uppercase tracking-wide text-subtle">Total Bs</p>
        <p class="text-3xl font-semibold text-strong">{{ number_format($summary->total_bs ?? 0, 2) }} Bs</p>
      </div>
      <div class="surface-card space-y-2">
        <p class="text-xs font-semibold uppercase tracking-wide text-subtle">Créditos</p>
        <p class="text-3xl font-semibold text-strong">{{ number_format($summary->total_orders ?? 0) }}</p>
      </div>
    </div>

    <div class="surface-card surface-card--flush">
      <div class="data-table-wrapper">
        <table class="data-table">
          <thead>
            <tr>
              <th>Factura</th>
              <th>Cliente</th>
              <th>Contacto</th>
              <th>Fecha</th>
              <th>Vencimiento</th>
              <th class="text-right">Total USD</th>
              <th class="text-right">Total Bs</th>
              <th class="text-center">Estado</th>
              <th class="text-right"></th>
            </tr>
          </thead>
          <tbody>
            @forelse ($credits as $credit)
              @php
                $overdue = $credit->due_date && $credit->due_date->isPast() && !$credit->credit_paid_at;
              @endphp
              <tr>
                <td class="font-semibold text-strong">{{ $credit->number }}</td>
                <td class="text-strong">
                  <div>{{ $credit->customer_name ?? 'Consumidor final' }}</div>
                  @if ($credit->customer_document)
                    <div class="text-xs text-subtle">{{ $credit->customer_document }}</div>
                  @endif
                </td>
                <td class="text-subtle">
                  @if ($credit->customer_phone)
                    <div>{{ $credit->customer_phone }}</div>
                  @endif
                  @if ($credit->customer_email)
                    <div class="text-xs text-tertiary">{{ $credit->customer_email }}</div>
                  @endif
                </td>
                <td class="text-subtle">{{ $credit->created_at->format('d/m/Y H:i') }}</td>
                <td class="text-subtle">
                  @if ($credit->due_date)
                    <span class="badge {{ $overdue ? 'badge-danger' : 'badge-info' }}">
                      {{ $credit->due_date->format('d/m/Y') }}
                    </span>
                  @else
                    <span class="text-xs text-tertiary">Sin definir</span>
                  @endif
                </td>
                <td class="text-right text-strong">${{ number_format($credit->total_usd, 2) }}</td>
                <td class="text-right text-strong">{{ number_format($credit->total_bs, 2) }} Bs</td>
                <td class="text-center">
                  <span class="badge {{ $credit->credit_paid_at ? 'badge-success' : 'badge-warning' }}">
                    {{ $credit->credit_paid_at ? 'Pagado' : 'Pendiente' }}
                  </span>
                </td>
                <td class="text-right">
                  <div class="inline-flex items-center gap-3">
                    <a href="{{ route('admin.sales.credits.show', $credit) }}" class="link-accent">Ver</a>
                    @if ($credit->whatsapp_url)
                      <a href="{{ $credit->whatsapp_url }}" class="link-success text-sm" target="_blank" rel="noopener">WhatsApp</a>
                    @endif
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="9" class="py-6 text-center text-subtle">No se encontraron créditos con los filtros seleccionados.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div class="table-footer">
        {{ $credits->links() }}
      </div>
    </div>
  </div>
</x-app-layout>
