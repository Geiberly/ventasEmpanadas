<x-app-layout>
  <x-slot name="header">
    <div class="flex flex-wrap items-center justify-between gap-3">
      <h2 class="text-xl font-semibold text-strong">Ingredientes</h2>
      <div class="flex flex-wrap items-center gap-2 sm:gap-3">
        @isset($rate)
          <a href="{{ route('admin.rate.edit') }}" class="link-muted text-sm">
            Tasa: {{ number_format($rate, 2, ',', '.') }} Bs/$
          </a>
        @endisset
        <a href="#form-nuevo" class="btn-primary">Nuevo</a>
      </div>
    </div>
  </x-slot>

  <div class="mx-auto max-w-7xl space-y-6 py-8 sm:px-6 lg:px-8">
    {{-- Alertas --}}
    @if(session('ok'))
      <div class="alert alert-success">{{ session('ok') }}</div>
    @endif
    @if($errors->any())
      <div class="alert alert-danger">
        <ul class="list-disc pl-5">
          @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
        </ul>
      </div>
    @endif

    {{-- ================== Formulario: Crear ================== --}}
    <form id="form-nuevo" method="POST" action="{{ route('admin.ingredients.store') }}" class="surface-card flex flex-col gap-4">
      @csrf

      <div class="grid grid-cols-1 gap-4 md:grid-cols-5">
        <div class="md:col-span-2">
          <label for="name" class="form-label">Nombre</label>
          <input id="name" name="name" class="form-control" placeholder="Ej: Harina de maíz" required>
          @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
          <label for="unit" class="form-label">Unidad</label>
          <select id="unit" name="unit" class="form-control" required>
            <option value="g">Gramos (g)</option>
            <option value="ml">Mililitros (ml)</option>
            <option value="unidad">Unidad</option>
          </select>
        </div>

        <div x-data="currencyInput({ initial: 0, name: 'cost_usd' })">
          <label for="cost_usd_display" class="form-label">Costo (USD)</label>
          <div class="relative">
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-subtle">$</span>
            <input
              id="cost_usd_display"
              type="text"
              inputmode="decimal"
              x-model="display"
              @input="sanitize()"
              @blur="format()"
              class="form-control pl-7 text-right"
              placeholder="1,20"
              autocomplete="off"
              required
            >
            {{-- valor real que se envía --}}
            <input type="hidden" :name="name" :value="numeric">
          </div>
        </div>

        <div>
          <label for="quantity_base" class="form-label">Base (g/ml)</label>
          <input id="quantity_base" type="number" name="quantity_base" value="1000" step="1" class="form-control">
        </div>
      </div>

      <div class="flex justify-end gap-2">
        <button type="reset" class="btn-ghost">Limpiar</button>
        <button type="submit" class="btn-primary">Guardar</button>
      </div>
    </form>

    {{-- ================== Tabla ================== --}}
    <div class="surface-card surface-card--flush">
      <div class="data-table-wrapper">
        <table class="data-table">
          <thead>
            <tr>
              <th>Ingrediente</th>
              <th>Unidad</th>
              <th class="text-right">Precio actual (USD)</th>
              <th class="text-right">Base</th>
              <th>Historial</th>
              <th class="text-right"></th>
            </tr>
          </thead>

          <tbody>
            @forelse($ingredients as $ing)
              <tr>
                <td class="font-semibold text-strong">{{ $ing->name }}</td>

                <td class="text-subtle">
                  <span class="badge">{{ $ing->unit }}</span>
                </td>

                {{-- Edición inline del precio con formato lindo --}}
                <td class="text-right">
                  <form method="POST" action="{{ route('admin.ingredients.update', $ing) }}"
                        class="inline-flex items-center gap-2"
                        x-data="currencyInput({ initial: {{ (float) $ing->cost_usd }}, name: 'cost_usd' })">
                    @csrf @method('PUT')

                    <div class="relative">
                      <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-2 text-subtle">$</span>
                      <input
                        type="text"
                        inputmode="decimal"
                        x-model="display"
                        @input="sanitize()"
                        @blur="format()"
                        class="form-control w-28 pl-6 text-right"
                        title="Actualizar precio de {{ $ing->name }}"
                      >
                      <input type="hidden" name="cost_usd" :value="numeric">
                    </div>

                    <button class="link-accent" title="Guardar">Guardar</button>
                  </form>
                </td>

                <td class="text-right text-strong">
                  {{ number_format($ing->quantity_base, 0, ',', '.') }}
                </td>

                <td>
                  @if($ing->prices->count())
                    <details>
                      <summary class="link-accent cursor-pointer">Ver</summary>
                      <ul class="mt-2 space-y-1 text-xs text-subtle">
                        @foreach($ing->prices as $p)
                          <li class="flex items-center justify-between gap-3">
                            <span>{{ $p->effective_from ? $p->effective_from->format('d/m/Y') : 'N/A' }}</span>
                            <span class="font-medium text-strong">
                              $ {{ number_format($p->cost_usd, 2, ',', '.') }}
                            </span>
                          </li>
                        @endforeach
                      </ul>
                    </details>
                  @else
                    <span class="text-subtle text-sm">Sin historial</span>
                  @endif
                </td>

                <td class="text-right">
                  <form action="{{ route('admin.ingredients.destroy', $ing) }}"
                        method="POST"
                        class="inline"
                        onsubmit="return confirm('¿Eliminar {{ $ing->name }}? Esta acción no se puede deshacer.');">
                    @csrf @method('DELETE')
                    <button class="link-danger">Eliminar</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td class="py-6 text-center text-subtle" colspan="6">Sin ingredientes</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      {{-- Si luego paginas: --}}
      {{-- <div class="table-footer">{{ $ingredients->links() }}</div> --}}
    </div>
  </div>

  {{-- ===== Componente Alpine para formatear precios ===== --}}
  <script>
    document.addEventListener('alpine:init', () => {
      Alpine.data('currencyInput', ({ initial = 0, name = 'cost_usd' } = {}) => ({
        display: '',
        numeric: 0,
        name,
        init() {
          this.numeric = Number(initial) || 0;
          this.display = this.formatter(this.numeric);
        },
        sanitize() {
          // permite números, puntos y comas; usa coma o punto como decimal
          const clean = this.display.replace(/[^\d.,]/g, '').replace(',', '.');
          this.numeric = parseFloat(clean) || 0;
        },
        format() {
          this.display = this.formatter(this.numeric);
        },
        formatter(n) {
          // Forzamos es-VE para que siempre sea 1.234,56
          try {
            return n.toLocaleString('es-VE', {
              minimumFractionDigits: 2,
              maximumFractionDigits: 2
            });
          } catch (e) {
            // fallback
            return Number(n).toFixed(2);
          }
        }
      }));
    });
  </script>
</x-app-layout>

