<x-app-layout>
  <x-slot name="header">
    <div class="flex flex-wrap items-center justify-between gap-3">
      <h2 class="text-xl font-semibold text-strong">Productos</h2>
      <div class="flex flex-wrap items-center gap-2 sm:gap-3">
        <a href="{{ route('admin.rate.edit') }}" class="link-muted text-sm">
          Tasa: {{ number_format($rate, 2) }} Bs/$
        </a>
        <a href="{{ route('admin.products.create') }}" class="btn-primary">Nuevo</a>
      </div>
    </div>
  </x-slot>

  <div class="mx-auto max-w-7xl space-y-6 py-8 sm:px-6 lg:px-8">
    @if(session('ok'))
      <div class="alert alert-success">
        {{ session('ok') }}
      </div>
    @endif

    <form method="GET" class="surface-card flex flex-col gap-3 md:flex-row md:items-center">
      <input
        type="text"
        name="q"
        value="{{ request('q') }}"
        placeholder="Buscar por nombre o SKU"
        class="form-control md:flex-1"
      >

      <select name="category" class="form-control md:w-60">
        <option value="">Todas las categorías</option>
        @foreach($categories as $c)
          <option value="{{ $c->id }}" @selected((string)$categoryId === (string)$c->id)>{{ $c->name }}</option>
        @endforeach
      </select>

      <button class="btn-ghost md:w-auto">Buscar</button>
    </form>

    <div class="surface-card surface-card--flush">
      <div class="data-table-wrapper">
        <table class="data-table">
          <thead>
            <tr>
              <th>SKU</th>
              <th>Nombre</th>
              <th>Categoría</th> {{-- NUEVO --}}
              <th class="text-right">Precio USD</th>
              <th class="text-right">Precio Bs</th>
              <th class="text-right">Stock</th>
              <th>Estado</th>
              <th class="text-right"></th>
            </tr>
          </thead>
          <tbody>
            @forelse($products as $p)
              <tr>
                <td class="font-mono text-sm text-subtle">{{ $p->sku }}</td>
                <td class="font-semibold text-strong">{{ $p->name }}</td>
                <td class="text-subtle">{{ $p->category?->name ?? '—' }}</td> {{-- NUEVO --}}
                <td class="text-right text-strong">${{ number_format($p->price_usd, 2) }}</td>
                <td class="text-right text-strong">{{ number_format($p->priceBs(), 2) }} Bs</td>
                <td class="text-right text-subtle">
                  @if($p->unlimited_stock)
                    <span class="inline-flex items-center justify-center rounded-full bg-[var(--badge-muted)] px-2 py-0.5 text-xs font-medium text-subtle" title="Stock ilimitado">&infin;</span>
                  @else
                    {{ $p->stock }}
                  @endif
                </td>
                <td class="text-center">
                  <span class="badge {{ $p->active ? 'badge-success' : 'badge-danger' }}">
                    {{ $p->active ? 'Activo' : 'Inactivo' }}
                  </span>
                </td>
                <td class="text-right">
                  <div class="inline-flex items-center gap-3">
                    <a href="{{ route('admin.products.edit', $p) }}" class="link-accent">Editar</a>
                    <form
                      action="{{ route('admin.products.destroy', $p) }}"
                      method="POST"
                      class="inline"
                      onsubmit="return confirm('Eliminar producto?');"
                    >
                      @csrf
                      @method('DELETE')
                      <button class="link-danger">Eliminar</button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td class="py-6 text-center text-subtle" colspan="8">Sin resultados</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div class="table-footer">
        {{ $products->links() }}
      </div>
    </div>
  </div>
</x-app-layout>
