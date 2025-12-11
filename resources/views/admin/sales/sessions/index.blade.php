<x-app-layout>
  <x-slot name="header">
    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
      <div>
        <h2 class="text-xl font-semibold text-strong">Control de ventas</h2>
        <p class="text-sm text-subtle">Resumen de cajas por cajera con totales en USD y Bs.</p>
      </div>
      <a
        href="{{ route('admin.sales.sessions.index', array_merge(request()->query(), ['status' => 'open'])) }}"
        class="link-accent text-sm">
        Ver cajas abiertas
      </a>
    </div>
  </x-slot>

  <div class="mx-auto max-w-7xl space-y-6 py-8 sm:px-6 lg:px-8">
    @if (session('ok'))
    <div class="alert alert-success">{{ session('ok') }}</div>
    @endif
    @if (session('error'))
    <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    <div class="surface-card">
      <form method="GET" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
        <div>
          <label class="form-label uppercase text-xs tracking-wide">Estado</label>
          <select name="status" class="form-control mt-1">
            <option value="open" @selected(($filters['status'] ?? 'open' )==='open' )>Abiertas</option>
            <option value="closed" @selected(($filters['status'] ?? 'open' )==='closed' )>Cerradas</option>
          </select>
        </div>
        <div>
          <label class="form-label uppercase text-xs tracking-wide">Cajera</label>
          <select name="user_id" class="form-control mt-1">
            <option value="">Todas</option>
            @foreach ($cashiers as $cashier)
            <option value="{{ $cashier->id }}" @selected(($filters['user_id'] ?? null)==$cashier->id)>{{ $cashier->name }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="form-label uppercase text-xs tracking-wide">Desde</label>
          <input type="date" name="from" value="{{ $filters['from'] ?? '' }}" class="form-control mt-1">
        </div>
        <div>
          <label class="form-label uppercase text-xs tracking-wide">Hasta</label>
          <input type="date" name="to" value="{{ $filters['to'] ?? '' }}" class="form-control mt-1">
        </div>
        <div class="flex items-end">
          <button class="btn-primary w-full">Filtrar</button>
        </div>
      </form>
    </div>

    <div class="grid gap-4 md:grid-cols-3">
      <div class="surface-card space-y-2">
        <p class="text-xs font-semibold uppercase tracking-wide text-subtle">Total USD</p>
        <p class="text-3xl font-semibold text-strong">${{ number_format($summary->usd ?? 0, 2) }}</p>
      </div>
      <div class="surface-card space-y-2">
        <p class="text-xs font-semibold uppercase tracking-wide text-subtle">Total Bs</p>
        <p class="text-3xl font-semibold text-strong">{{ number_format($summary->bs ?? 0, 2) }} Bs</p>
      </div>
      <div class="surface-card space-y-2">
        <p class="text-xs font-semibold uppercase tracking-wide text-subtle">Facturas registradas</p>
        <p class="text-3xl font-semibold text-strong">{{ number_format($summary->orders_count ?? 0) }}</p>
      </div>
    </div>

    <div class="surface-card surface-card--flush">
      <div class="data-table-wrapper">
        <table class="data-table">
          <thead>
            <tr>
              <th>Cajera</th>
              <th>Apertura</th>
              <th>Cierre</th>
              <th class="text-right">Ventas USD</th>
              <th class="text-right">Ventas Bs</th>
              <th class="text-center">Facturas</th>
              <th class="text-right"></th>
            </tr>
          </thead>
          <tbody>
            @forelse ($sessions as $session)
            <tr>
              <td>
                <div class="font-semibold text-strong">{{ $session->user?->name ?? 'Sin asignar' }}</div>
                <div class="text-xs text-subtle">ID #{{ $session->id }}</div>
              </td>
              <td class="text-subtle">{{ optional($session->opened_at)->format('d/m/Y H:i') ?? 'N/D' }}</td>
              <td class="text-subtle">
                @if ($session->closed_at)
                {{ $session->closed_at->format('d/m/Y H:i') }}
                @else
                <span class="badge badge-info">Abierta</span>
                @endif
              </td>
              <td class="text-right text-strong">
                ${{ number_format($session->orders_total_usd ?? 0, 2) }}
              </td>
              <td class="text-right text-strong">
                {{ number_format($session->orders_total_bs ?? 0, 2) }} Bs
              </td>
              <td class="text-center text-subtle">
                {{ $session->orders_count ?? 0 }}
              </td>
              <td class="text-right">
                <div class="inline-flex items-center gap-3">
                  <a href="{{ route('admin.sales.sessions.show', $session) }}" class="link-accent">Ver</a>
                  @if ($session->closed_at)
                  <a href="{{ route('admin.sales.sessions.pdf', $session) }}" class="link-muted text-sm">PDF</a>
                  @endif
                </div>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="7" class="py-6 text-center text-subtle">No se encontraron cajas con los filtros seleccionados.</td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div class="table-footer">
        {{ $sessions->links() }}
      </div>
    </div>
  </div>
</x-app-layout>