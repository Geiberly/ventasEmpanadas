<x-app-layout>
  <x-slot name="header">
    <div class="flex flex-wrap items-center justify-between gap-3">
      <h2 class="text-xl font-semibold text-strong">Recetas</h2>
      <div class="text-sm text-subtle">Costeo estimado por producto</div>
    </div>
  </x-slot>
  <div class="mx-auto max-w-7xl space-y-6 py-8 sm:px-6 lg:px-8">
    @if (session('ok'))
      <div class="alert alert-success">{{ session('ok') }}</div>
    @endif

    <form method="GET" class="surface-card flex flex-col gap-3 md:flex-row md:items-center">
      <input type="text" name="q" value="{{ request('q') }}" placeholder="Buscar producto" class="form-control md:flex-1" aria-label="Buscar producto">
      <button class="btn-ghost md:w-auto">Buscar</button>
    </form>

    <div class="surface-card surface-card--flush">
      <div class="data-table-wrapper">
        <table class="data-table">
          <thead>
            <tr>
              <th>Producto</th>
              <th>Ingredientes</th>
              <th class="text-right">Costo estimado</th>
              <th class="text-right"></th>
            </tr>
          </thead>
          <tbody>
            @forelse ($products as $p)
              @php
                $total = 0;
                foreach ($p->ingredients as $it) {
                  $unitCost = (float) ($it->cost_usd ?? 0) / max(1, (float) ($it->quantity_base ?? 1));
                  $total += $unitCost * (float) ($it->pivot->qty ?? 0);
                }
              @endphp
              <tr>
                <td>
                  <div class="font-medium text-strong">{{ $p->name }}</div>
                  @if(!blank($p->description))
                  <div class="text-xs text-subtle line-clamp-1">{{ $p->description }}</div>
                  @endif
                </td>
                <td>
                  <span class="badge">{{ $p->ingredients->count() }} ingredientes</span>
                </td>
                <td class="text-right font-semibold">${{ number_format($total, 2) }}</td>
                <td class="text-right">
                  <a href="{{ route('admin.recipes.edit', $p) }}" class="link-accent">Editar</a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="4" class="py-6 text-center text-subtle">Sin resultados</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      @if(method_exists($products, 'links'))
        <div class="table-footer">
          {{ $products->withQueryString()->links() }}
        </div>
      @endif
    </div>
  </div>
</x-app-layout>

