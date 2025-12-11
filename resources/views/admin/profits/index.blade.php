<x-app-layout>
  <x-slot name="header">
    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
      <div>
        <h2 class="text-xl font-semibold text-strong">Ganancias y costos</h2>
        <p class="text-sm text-subtle">Costeo por receta, precio sugerido y márgenes por período.</p>
      </div>
    </div>
  </x-slot>

  <div class="mx-auto max-w-7xl space-y-6 py-8 sm:px-6 lg:px-8">
    @if (session('ok'))
      <div class="alert alert-success">{{ session('ok') }}</div>
    @endif

    <!-- Calculadora rápida -->
    <div class="surface-card p-4" x-data="{ useRecipe: {{ $calc['use_recipe'] ? 'true' : 'false' }} }">
      <h3 class="text-lg font-semibold text-strong mb-3">Calculadora rápida</h3>

      <form method="GET" action="{{ route('admin.profits.index') }}" class="grid gap-4 md:grid-cols-6">
        <div class="md:col-span-2">
          <label class="label">Producto (si usas receta)</label>
          <select name="product_id" class="form-control" :disabled="!useRecipe" aria-label="Producto para usar receta">
            <option value="">— Seleccionar —</option>
            @foreach($products as $p)
              <option value="{{ $p->id }}" @selected((int)request('product_id') === $p->id)>{{ $p->name }}</option>
            @endforeach
          </select>
        </div>

        <div>
          <label class="label">Usar receta</label>
          <div class="flex items-center gap-2 mt-2">
            <input type="hidden" name="use_recipe" :value="useRecipe ? 1 : 0">
            <input type="checkbox" class="h-5 w-5" x-model="useRecipe" aria-label="Usar receta del producto">
            <span class="text-sm text-subtle">Si está activo, el costo vendrá del producto</span>
          </div>
        </div>

        <div>
          <label class="label">Costo unitario (USD)</label>
          <input type="number" step="0.0001" name="cost_usd" class="form-control" :disabled="useRecipe"
                 value="{{ old('cost_usd', $calc['cost_usd']) }}" placeholder="Si no usas receta" aria-label="Costo unitario manual">
        </div>

        <div>
          <label class="label">Merma (%)</label>
          <input type="number" step="0.1" name="waste_pct" class="form-control" value="{{ old('waste_pct', $calc['waste_pct']) }}">
        </div>

        <div>
          <label class="label">Comisiones (%)</label>
          <input type="number" step="0.1" name="fees_pct" class="form-control" value="{{ old('fees_pct', $calc['fees_pct']) }}">
        </div>

        <div>
          <label class="label">Margen deseado (%)</label>
          <input type="number" step="0.1" name="target_margin" class="form-control" value="{{ old('target_margin', $calc['target_margin']) }}">
        </div>

        <div class="md:col-span-6">
          <button class="btn btn-primary">Recalcular</button>
        </div>
      </form>

      @if(!is_null($calc['suggested']))
        <div class="grid gap-4 md:grid-cols-3 mt-4">
          <div class="surface-card p-4">
            <p class="text-xs uppercase text-subtle">Precio sugerido</p>
            <p class="text-2xl font-semibold mt-2">${{ number_format($calc['suggested'], 2) }}</p>
          </div>
          <div class="surface-card p-4">
            <p class="text-xs uppercase text-subtle">Costo efectivo</p>
            <p class="text-2xl font-semibold mt-2">${{ number_format($calc['effective_cost'], 4) }}</p>
          </div>
          <div class="surface-card p-4">
            <p class="text-xs uppercase text-subtle">Margen objetivo</p>
            <p class="text-2xl font-semibold mt-2">{{ number_format($calc['target_margin'], 1) }}%</p>
          </div>
        </div>
      @endif
    </div>

    <!-- Ganancias por período -->
    <div class="surface-card p-4" x-data="{ mode: '{{ $range }}' }">
      <div class="mb-4">
        <h3 class="text-lg font-semibold text-strong">Ganancias por período</h3>
      </div>

      <form method="GET" action="{{ route('admin.profits.index') }}" class="grid gap-4 md:grid-cols-5">
        <div>
          <label class="label">Rango</label>
          <select name="range" class="form-control" x-model="mode" aria-label="Rango de fechas">
            <option value="today" {{ $range==='today'?'selected':'' }}>Hoy</option>
            <option value="week"  {{ $range==='week'?'selected':'' }}>Esta semana</option>
            <option value="custom"{{ $range==='custom'?'selected':'' }}>Personalizado</option>
          </select>
        </div>
        <div>
          <label class="label">Desde</label>
          <input type="date" name="from" class="form-control" :disabled="mode!=='custom'" value="{{ optional($from)->toDateString() }}" aria-label="Fecha desde">
        </div>
        <div>
          <label class="label">Hasta</label>
          <input type="date" name="to" class="form-control" :disabled="mode!=='custom'" value="{{ optional($to)->toDateString() }}" aria-label="Fecha hasta">
        </div>
        <div class="md:col-span-2 flex items-end">
          <button class="btn btn-ghost w-full md:w-auto">Aplicar</button>
        </div>
      </form>

      <div class="grid gap-4 md:grid-cols-4 mt-4">
        <div class="surface-card p-4">
          <p class="text-xs uppercase text-subtle">Ingresos</p>
          <p class="text-2xl font-semibold mt-2">${{ number_format($totals['revenue_usd'], 2) }}</p>
        </div>
        <div class="surface-card p-4">
          <p class="text-xs uppercase text-subtle">COGS</p>
          <p class="text-2xl font-semibold mt-2">${{ number_format($totals['cogs_usd'], 2) }}</p>
        </div>
        <div class="surface-card p-4">
          <p class="text-xs uppercase text-subtle">Ganancia</p>
          <p class="text-2xl font-semibold mt-2">${{ number_format($totals['gross_usd'], 2) }}</p>
        </div>
        <div class="surface-card p-4">
          <p class="text-xs uppercase text-subtle">Margen</p>
          <p class="text-2xl font-semibold mt-2">{{ number_format($totals['margin_pct'], 2) }}%</p>
        </div>
      </div>
    </div>

    <div class="surface-card surface-card--flush">
      <div class="data-table-wrapper">
        <table class="data-table">
          <thead>
            <tr>
              <th>Producto</th>
              <th class="text-right">Cantidad</th>
              <th class="text-right">Precio prom.</th>
              <th class="text-right">Costo unit.</th>
              <th class="text-right">Ingresos</th>
              <th class="text-right">COGS</th>
              <th class="text-right">Ganancia</th>
              <th class="text-right">Margen</th>
            </tr>
          </thead>
          <tbody>
            @forelse($rows as $r)
              <tr>
                <td class="font-medium text-strong">{{ $r['product_name'] }}</td>
                <td class="text-right">{{ number_format($r['qty']) }}</td>
                <td class="text-right">${{ number_format($r['unit_price_avg'], 2) }}</td>
                <td class="text-right">${{ number_format($r['unit_cost'], 4) }}</td>
                <td class="text-right">${{ number_format($r['revenue_usd'], 2) }}</td>
                <td class="text-right">${{ number_format($r['cogs_usd'], 2) }}</td>
                <td class="text-right">${{ number_format($r['gross_usd'], 2) }}</td>
                <td class="text-right">{{ number_format($r['margin_pct'], 2) }}%</td>
              </tr>
            @empty
              <tr>
                <td colspan="8" class="py-6 text-center text-subtle">No hay ventas en el rango.</td>
              </tr>
            @endforelse
          </tbody>
          <tfoot>
            <tr>
              <th>Totales</th>
              <th></th>
              <th></th>
              <th></th>
              <th class="text-right">${{ number_format($totals['revenue_usd'], 2) }}</th>
              <th class="text-right">${{ number_format($totals['cogs_usd'], 2) }}</th>
              <th class="text-right">${{ number_format($totals['gross_usd'], 2) }}</th>
              <th class="text-right">{{ number_format($totals['margin_pct'], 2) }}%</th>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>

    @if(class_exists(\App\Models\ProductCost::class) && \Illuminate\Support\Facades\Schema::hasTable('product_costs'))
      <div class="surface-card p-4">
        <h3 class="text-lg font-semibold text-strong mb-3">Costo manual por producto</h3>
        <form method="POST" action="{{ route('admin.profits.cost.store') }}" class="grid gap-3 md:grid-cols-4">
          @csrf
          <div>
            <label class="label">Producto</label>
            <select name="product_id" class="form-control">
              @foreach($products as $p)
                <option value="{{ $p->id }}">{{ $p->name }}</option>
              @endforeach
            </select>
          </div>
          <div>
            <label class="label">Costo unitario (USD)</label>
            <input type="number" step="0.0001" name="cost_usd" class="form-control" required>
          </div>
          <div>
            <label class="label">Vigente desde</label>
            <input type="date" name="effective_from" class="form-control" value="{{ now()->toDateString() }}">
          </div>
          <div class="md:col-span-4">
            <label class="label">Notas</label>
            <textarea name="notes" class="form-control" rows="2"></textarea>
          </div>
          <div class="md:col-span-4">
            <button class="btn btn-primary">Guardar costo</button>
          </div>
        </form>
      </div>
    @endif

  </div>
</x-app-layout>

