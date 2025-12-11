@php
  /** @var \App\Models\Product|null $product */
  $p = $product ?? null;
@endphp

<div class="grid gap-4 md:grid-cols-2">
  <div>
    <label class="form-label">SKU</label>
    <input
      name="sku"
      value="{{ old('sku', $p->sku ?? '') }}"
      required
      maxlength="50"
      class="form-control mt-1"
    >
    @error('sku')
      <p class="form-helper">{{ $message }}</p>
    @enderror
  </div>

  <div>
    <label class="form-label">Nombre</label>
    <input
      name="name"
      value="{{ old('name', $p->name ?? '') }}"
      required
      maxlength="120"
      class="form-control mt-1"
    >
    @error('name')
      <p class="form-helper">{{ $message }}</p>
    @enderror
  </div>
</div>

{{-- NUEVO: Categoría --}}
<div class="grid gap-4 md:grid-cols-2">
  <div class="md:col-span-1">
    <label class="form-label">Categoría</label>
    <select name="category_id" class="form-control mt-1">
      <option value="">Sin categoría</option>
      @foreach(($categories ?? collect()) as $c)
        <option value="{{ $c->id }}"
          @selected((string)old('category_id', $p->category_id ?? '') === (string)$c->id)>
          {{ $c->name }}
        </option>
      @endforeach
    </select>
    @error('category_id')
      <p class="form-helper">{{ $message }}</p>
    @enderror
  </div>
</div>

{{-- ======================================================== --}}
{{-- SECCIÓN DE PRECIOS MODIFICADA                          --}}
{{-- ======================================================== --}}
<div class="grid gap-4 md:grid-cols-3">
  <div>
    <label class="form-label">Precio (Bs)</label>
    {{-- CAMBIADO: Ya no es readonly. Ahora puedes escribir aquí --}}
    <input
      id="price_bs"
      name="price_bs" {{-- Añadido para que old() funcione --}}
      type="number"
      step="0.01"
      {{-- Añadido: Calcula el valor inicial --}}
      value="{{ old('price_bs', $p ? number_format($p->price_usd * $rate, 2, '.', '') : '') }}"
      placeholder="Ej: 400.00"
      class="form-control mt-1" {{-- Quitadas clases de readonly --}}
    >
  </div>

  <div>
    <label class="form-label">Precio (USD)</label>
    <input
      id="price_usd"
      name="price_usd"
      type="number"
      step="any"  {{-- CAMBIADO: de 0.01 a "any" para alta precisión --}}
      min="0"
      value="{{ old('price_usd', $p->price_usd ?? '0.00') }}"
      required
      placeholder="Ej: 1.33333"
      class="form-control mt-1"
    >
    @error('price_usd')
      <p class="form-helper">{{ $message }}</p>
    @enderror
  </div>

  <div>
    <label class="form-label">Tasa (Bs/$)</label>
    <input
      id="rate"
      type="number"
      step="0.0001"
      value="{{ number_format($rate, 4, '.', '') }}"
      readonly
      class="form-control mt-1 bg-[var(--bg-muted)] text-subtle"
    >
    <p class="mt-1 text-xs text-subtle">
      Editar tasa: <a class="link-accent" href="{{ route('admin.rate.edit') }}">aqui</a>
    </p>
  </div>
</div>
{{-- ======================================================== --}}
{{-- FIN DE SECCIÓN MODIFICADA                              --}}
{{-- ======================================================== --}}


<div
  x-data="{
    unlimited: @json((bool) old('unlimited_stock', $p->unlimited_stock ?? false)),
    stockValue: @json((int) old('stock', $p->stock ?? 0))
  }"
  x-init="$watch('unlimited', value => { if (value) stockValue = 0; })"
  class="grid gap-4 md:grid-cols-3"
>
  <div>
    <label class="form-label">Stock</label>
    <input
      name="stock"
      type="number"
      min="0"
      step="1"
      x-model.number="stockValue"
      :readonly="unlimited"
      :required="!unlimited"
      :class="['form-control mt-1', unlimited ? 'opacity-60 cursor-not-allowed' : '']"
    >
    <p class="mt-1 text-xs text-subtle" x-show="unlimited">Sin limite de existencias para este producto.</p>
    @error('stock')
      <p class="form-helper">{{ $message }}</p>
    @enderror
  </div>

  <div class="flex flex-col justify-end gap-1">
    <label class="form-label">Control de stock</label>
    <label class="inline-flex items-center gap-2">
      <input
        type="checkbox"
        name="unlimited_stock"
        value="1"
        x-model="unlimited"
        class="form-checkbox"
      >
      <span class="text-sm text-subtle">Sin limite</span>
    </label>
    <p class="text-xs text-subtle">Desmarca para controlar el inventario manualmente.</p>
  </div>

  <div class="flex items-end">
    <label class="inline-flex items-center gap-2">
      <input
        type="checkbox"
        name="active"
        value="1"
        {{ old('active', $p->active ?? true) ? 'checked' : '' }}
        class="form-checkbox"
      >
      <span class="text-sm text-subtle">Activo</span>
    </label>
  </div>
</div>

<div class="flex items-center justify-end gap-2 pt-2">
  <a href="{{ route('admin.products.index') }}" class="btn-ghost">Cancelar</a>
  <button class="btn-primary">
    {{ ($mode ?? 'create') === 'edit' ? 'Actualizar' : 'Crear' }}
  </button>
</div>

{{-- ======================================================== --}}
{{-- SCRIPT MODIFICADO                                      --}}
{{-- ======================================================== --}}
<script>
  (function() {
    const priceUsd = document.getElementById('price_usd');
    const rate     = document.getElementById('rate');
    const priceBs  = document.getElementById('price_bs');

    if (!priceUsd || !rate || !priceBs) {
      console.warn('Elementos de precio no encontrados, calculadora deshabilitada.');
      return;
    }

    // Tu función original: Calcula Bs desde USD
    function recalcBsFromUsd() {
      const usd = parseFloat(priceUsd.value || 0);
      const r   = parseFloat(rate.value || 0);
      priceBs.value = Number.isFinite(usd * r) ? (usd * r).toFixed(2) : '';
    }

    // NUEVA FUNCIÓN: Calcula USD desde Bs
    function recalcUsdFromBs() {
      const bs = parseFloat(priceBs.value || 0);
      const r  = parseFloat(rate.value || 0);
      if (bs > 0 && r > 0) {
        // La clave: sin .toFixed() para mantener la precisión
        priceUsd.value = bs / r;
      } else {
        priceUsd.value = '';
      }
    }

    // AÑADIDOS LISTENERS PARA AMBAS DIRECCIONES
    priceUsd?.addEventListener('input', recalcBsFromUsd);
    priceBs?.addEventListener('input', recalcUsdFromBs);

    // Tu cálculo inicial está bien, calcula Bs en base al USD cargado
    recalcBsFromUsd();
  })();
</script>

