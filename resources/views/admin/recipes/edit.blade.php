<x-app-layout>
  <x-slot name="header">
    <div class="flex items-center justify-between">
      <div>
        <h2 class="text-xl font-semibold text-strong">
          Editar receta: <span class="text-accent">{{ $product->name }}</span>
        </h2>
        <p class="text-sm text-subtle">Agrega ingredientes y ajusta cantidades para la receta.</p>
      </div>
      <a href="{{ route('admin.recipes.index') }}" class="btn-ghost px-3 py-2 rounded-xl">Volver</a>
    </div>
  </x-slot>

  <div class="mx-auto max-w-6xl py-8 sm:px-6 lg:px-8">
    <div class="surface-card rounded-2xl ring-1 ring-[var(--border-subtle)] shadow-sm">
      {{-- Formulario: Agregar ingrediente a la receta --}}
      <div class="p-4 sm:p-6 border-b border-[var(--border-subtle)]/60">
        <h3 class="text-lg font-semibold text-strong mb-4">Agregar ingrediente</h3>
        <form method="POST" action="{{ route('admin.recipes.store', $product) }}" class="grid gap-4 md:grid-cols-5">
          @csrf
          <div class="md:col-span-3">
            <label for="ingredient_id" class="form-label">Ingrediente</label>
            <select id="ingredient_id" name="ingredient_id" class="form-control w-full" required>
              <option value="">ó Seleccionar ó</option>
              @foreach($ingredients as $ing)
                <option value="{{ $ing->id }}">{{ $ing->name }} ({{ $ing->unit }})</option>
              @endforeach
            </select>
          </div>
          <div>
            <label for="qty" class="form-label">Cantidad</label>
            <input id="qty" name="qty" type="number" step="0.001" min="0.001" class="form-control text-right" placeholder="0.000" required>
          </div>
          <div class="flex items-end">
            <button class="btn-primary w-full">Agregar</button>
          </div>
        </form>
      </div>

      {{-- Tabla: Ingredientes actuales de la receta --}}
      <div class="p-4 sm:p-6">
        <div class="overflow-x-auto">
          <table class="w-full table-auto text-sm">
            <thead class="bg-[var(--bg-muted)]/60">
              <tr>
                <th class="text-left px-3 py-2 font-semibold">Ingrediente</th>
                <th class="text-left px-3 py-2 font-semibold">Unidad</th>
                <th class="text-right px-3 py-2 font-semibold whitespace-nowrap">Cantidad</th>
                <th class="text-right px-3 py-2 font-semibold whitespace-nowrap">Costo unit.</th>
                <th class="text-right px-3 py-2 font-semibold whitespace-nowrap">Subtotal</th>
                <th class="px-3 py-2 w-20"></th>
              </tr>
            </thead>
            <tbody>
              @php $acum = 0; @endphp
              @forelse ($product->ingredients as $ing)
                @php
                  $unit = $ing->unit ?? 'u';
                  $base = max(1, (float) ($ing->quantity_base ?? 1));
                  $unitCost = (float) ($ing->cost_usd ?? 0) / $base;
                  $qty = (float) ($ing->pivot->qty ?? 0);
                  $sub = $unitCost * $qty;
                  $acum += $sub;
                @endphp
                <tr class="border-t border-[var(--border-subtle)]/60">
                  <td class="px-3 py-2">
                    <div class="font-medium text-strong">{{ $ing->name }}</div>
                    <div class="text-[11px] text-subtle">ID: {{ $ing->id }}</div>
                  </td>
                  <td class="px-3 py-2">
                    <span class="badge">{{ $unit }}</span>
                  </td>
                  <td class="px-3 py-2">
                    <form method="POST" action="{{ route('admin.recipes.update', [$product, $ing->id]) }}" class="flex items-center gap-2 justify-end">
                      @csrf @method('PUT')
                      <input class="form-control w-28 text-right" type="number" name="qty" value="{{ number_format($qty, 3, '.', '') }}" min="0.001" step="0.001" required aria-label="Cantidad de {{ $ing->name }}">
                      <button class="link-accent" type="submit">Actualizar</button>
                    </form>
                  </td>
                  <td class="px-3 py-2 text-right">${{ number_format($unitCost, 4) }} / {{ $unit }}</td>
                  <td class="px-3 py-2 text-right"><span class="font-medium">${{ number_format($sub, 2) }}</span></td>
                  <td class="px-3 py-2 text-right">
                    <form method="POST" action="{{ route('admin.recipes.destroy', [$product, $ing->id]) }}" onsubmit="return confirm('¬øEliminar ingrediente de la receta?')">
                      @csrf @method('DELETE')
                      <button class="text-rose-600 hover:underline px-2 py-1 rounded" aria-label="Quitar {{ $ing->name }}">Quitar</button>
                    </form>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="6" class="px-3 py-6 text-center text-subtle">Este producto no tiene ingredientes a√∫n. Agrega el primero arriba.</td>
                </tr>
              @endforelse
            </tbody>
            <tfoot class="bg-[var(--bg-muted)]/40">
              <tr>
                <td class="px-3 py-3 font-semibold text-right" colspan="4">Costo total receta</td>
                <td class="px-3 py-3 font-semibold text-right">${{ number_format($acum, 2) }}</td>
                <td></td>
              </tr>
            </tfoot>
          </table>
        </div>
        <div class="mt-5 flex items-center justify-end gap-2">
          <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-accent px-4 py-2 rounded-xl">Ver producto</a>
        </div>
      </div>
    </div>
  </div>
</x-app-layout>


