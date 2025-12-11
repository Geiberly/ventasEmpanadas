<x-app-layout>
  <x-slot name="header">
    {{-- Estilos para botones y modales --}}
    <style>
      .payment-btn.selected {
        background-color: #4f46e5;
        color: #fff;
        border-color: #4f46e5;
      }

      .dark .payment-btn.selected {
        background-color: #6366f1;
        border-color: #6366f1;
        color: #fff;
      }

      /* Estilos para el modal */
      .modal-backdrop {
        background-color: rgba(0, 0, 0, 0.5);
        transition: opacity 0.3s ease;
      }

      .modal-content {
        transition: transform 0.3s ease;
      }
    </style>
    <div class="flex items-center justify-between">
      <div>
        <h2 class="font-semibold text-xl text-strong">Nueva venta</h2>
        <p class="text-sm text-subtle">Tasa del día: {{ number_format($rate, 2) }} Bs/$</p>
      </div>
      <a href="{{ route('cajera.dashboard') }}" class="rounded-xl border border-[var(--border-subtle)] px-3 py-2 text-sm font-medium text-strong hover:bg-[var(--bg-surface-hover)]">Regresar</a>
    </div>
  </x-slot>

  <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8"
    x-data='multiOrderManager({
        products: {{ $products->map(fn($p) => ["id" => $p->id, "name" => $p->name, "sku" => $p->sku, "price_usd" => (float) $p->price_usd, "price_bs" => (float) $p->priceBs(), "stock" => (int) $p->stock, "unlimited_stock" => (bool) $p->unlimited_stock])->values()->toJson() }},
        methods: {{ collect($methods)->map(fn($m,$key) => ["key" => $key, "label" => $m["label"], "currency" => $m["currency"]])->values()->toJson() }},
        rate: {{ (float) $rate }},
        lookupUrl: @json(route("cajera.customers.lookup")),
        listCustomersUrl: @if(Route::has(' cajera.customers.list')) @json(route('cajera.customers.list')) @else null @endif
    })'>

    <!-- Pestañas de Órdenes -->
    <div class="flex items-center border-b border-[var(--border-subtle)] px-2 sm:px-0">
      <div class="flex-1 flex items-center gap-1 overflow-x-auto">
        <template x-for="(order, index) in orders" :key="order.id">
          <button
            @click="selectOrder(order.id)"
            :class="{ 'bg-[var(--bg-surface)] border-[var(--border-subtle)] text-indigo-500': activeOrderId === order.id, 'border-transparent text-subtle hover:bg-[var(--bg-page)]': activeOrderId !== order.id }"
            class="relative flex items-center gap-2 whitespace-nowrap rounded-t-lg border-l border-t border-r px-4 py-2.5 text-sm font-semibold transition">
            <span x-text="getOrderDisplayName(order)"></span>
            <div
              x-show="orders.length > 1"
              @click.stop="confirmRemoveOrder(order.id)"
              role="button"
              class="ml-2 -mr-1 flex h-5 w-5 items-center justify-center rounded-full text-slate-400 hover:bg-slate-200 hover:text-slate-600 dark:hover:bg-slate-700 dark:hover:text-slate-200"
              aria-label="Cerrar orden">
              <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </div>
          </button>
        </template>
      </div>
      <button @click="addOrder" class="ml-2 flex items-center justify-center rounded-md border border-[var(--border-subtle)] bg-[var(--bg-page)] p-2 hover:bg-[var(--bg-surface)]" aria-label="Nueva Orden">
        <svg class="h-5 w-5 text-strong" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="currentColor" stroke-width="2">
          <path d="M12 4.5v15m7.5-7.5h-15" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
      </button>
    </div>

    <!-- Mensaje de éxito -->
    @if (session('ok'))
    <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800 flex items-center justify-between">
      <span>{{ session('ok') }}</span>
      @if (session('ticket_url'))
      <a href="{{ session('ticket_url') }}" target="_blank" rel="noopener" class="rounded-xl bg-emerald-600 px-3 py-1.5 text-white text-sm font-semibold hover:bg-emerald-700">Imprimir ticket</a>
      @endif
    </div>
    @endif

    <form method="POST" action="{{ route('cajera.orders.store') }}" @submit.prevent="onBeforeSubmit($event)" class="space-y-6 pt-6">
      @csrf
      <input type="hidden" name="draft_id" :value="activeOrderId">

      <div class="grid gap-6 lg:grid-cols-[2fr_1fr]">
        <!-- Columna izquierda -->
        <div class="space-y-6">
          <!-- CLIENTE -->
          <div class="rounded-xl bg-[var(--bg-surface)] p-5 shadow-sm border border-[var(--border-subtle)]">
            <div class="flex items-center justify-between">
              <h3 class="text-sm font-semibold text-strong uppercase tracking-wide">Cliente</h3>
              <div class="flex items-center gap-4">
                <button type="button" @click="openCustomerModal()" class="flex items-center gap-2 text-sm text-indigo-600 dark:text-indigo-400 hover:underline">
                  <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                  </svg>
                  <span>Buscar cliente</span>
                </button>
                <button type="button" @click="toggleCustomerPanel()" class="text-sm text-indigo-600 dark:text-indigo-400 hover:underline">
                  <span x-text="activeOrder && activeOrder.customerPanelOpen ? 'Ocultar campos' : 'Editar manualmente'"></span>
                </button>
              </div>
            </div>
            <div class="mt-4 space-y-4" x-show="activeOrder && activeOrder.customerPanelOpen" x-transition>
              <div class="grid gap-4 sm:grid-cols-3">
                <div class="sm:col-span-2">
                  <label class="block text-xs font-semibold uppercase text-subtle">Nombre / Razón social</label>
                  <input type="text" name="customer_name" x-model="activeOrder.customer.name" maxlength="120" class="mt-1 w-full rounded-xl border-[var(--border-subtle)] bg-[var(--bg-page)] text-strong text-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Consumidor final">
                </div>
                <div>
                  <label class="block text-xs font-semibold uppercase text-subtle">Documento / RIF</label>
                  <div class="mt-1 flex flex-col gap-2 sm:flex-row">
                    <select name="customer_document_type" x-model="activeOrder.customer.documentType" class="w-full rounded-xl border-[var(--border-subtle)] bg-[var(--bg-surface)] text-strong text-sm focus:border-indigo-500 focus:ring-indigo-500 sm:w-24">
                      @php $documentTypes = ['V' => 'V', 'E' => 'E', 'J' => 'J', 'P' => 'P', 'G' => 'G']; @endphp
                      @foreach($documentTypes as $key => $label)
                      <option value="{{ $key }}">{{ $label }}</option>
                      @endforeach
                    </select>
                    <input type="text" name="customer_document_number"
                      x-model.debounce.300ms="activeOrder.customer.documentNumber"
                      @input="if(activeOrder) activeOrder._manuallySelected = false"
                      maxlength="30"
                      class="w-full rounded-xl border-[var(--border-subtle)] bg-[var(--bg-page)] text-strong text-sm focus:border-indigo-500 focus:ring-indigo-500 sm:flex-1"
                      placeholder="00000000">
                  </div>
                  <input type="hidden" name="customer_document" :value="documentDisplay()">
                  <p class="mt-1 text-xs text-subtle" x-show="activeOrder && activeOrder.customerLookupLoading">Buscando...</p>
                </div>
                <div class="sm:col-span-2">
                  <label class="block text-xs font-semibold uppercase text-subtle">Dirección</label>
                  <input type="text" name="customer_address" x-model="activeOrder.customer.address" maxlength="160" class="mt-1 w-full rounded-xl border-[var(--border-subtle)] bg-[var(--bg-page)] text-strong text-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Calle, edificio, referencia">
                </div>
                <div>
                  <label class="block text-xs font-semibold uppercase text-subtle">Teléfono</label>
                  <input type="text" name="customer_phone" x-model="activeOrder.customer.phone" maxlength="30" class="mt-1 w-full rounded-xl border-[var(--border-subtle)] bg-[var(--bg-page)] text-strong text-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="+58 412 000 0000">
                </div>
                <div>
                  <label class="block text-xs font-semibold uppercase text-subtle">Email</label>
                  <input type="email" name="customer_email" x-model="activeOrder.customer.email" maxlength="120" class="mt-1 w-full rounded-xl border-[var(--border-subtle)] bg-[var(--bg-page)] text-strong text-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="correo@ejemplo.com">
                </div>
              </div>
            </div>
          </div>

          <!-- BUSCAR / AGREGAR PRODUCTOS -->
          <div class="rounded-xl bg-[var(--bg-surface)] p-5 shadow-sm border border-[var(--border-subtle)]">
            <div class="flex items-center justify-between mb-3">
              <h3 class="text-sm font-semibold text-strong uppercase tracking-wide">Productos</h3>
              <span class="text-xs text-subtle" x-text="products.length + ' disponibles'"></span>
            </div>
            <div class="flex items-center gap-3">
              <div class="relative w-full">
                <input type="text" x-model="searchTerm" @keydown.enter.prevent="quickAddFirst()" class="w-full rounded-xl border-[var(--border-subtle)] bg-[var(--bg-page)] text-strong ps-9 text-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Buscar por nombre o SKU">
                <svg class="absolute left-3 top-2.5 h-4 w-4 text-subtle" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-4.3-4.3M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                </svg>
              </div>
              <button type="button" @click="quickAddFirst()" class="rounded-xl bg-indigo-600 px-3 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Agregar</button>
            </div>

            <div class="mt-4 grid grid-cols-1 gap-2 sm:grid-cols-2 lg:grid-cols-3 max-h-[300px] overflow-auto pr-2">
              <template x-for="p in filteredProducts()" :key="p.id">
                <button type="button" @click="quickAdd(p)"
                  class="flex items-center justify-between rounded-xl border p-3 text-left transition-colors w-full"
                  :class="{
                            'bg-indigo-100 border-indigo-400 dark:bg-indigo-500/20 dark:border-indigo-500': isProductInOrder(p.id),
                            'border-[var(--border-subtle)] hover:bg-[var(--bg-surface-hover)]': !isProductInOrder(p.id)
                        }">
                  <div>
                    <p class="font-medium text-strong" x-text="p.name"></p>
                    <p class="text-xs text-subtle" x-text="'SKU: ' + (p.sku || '-')"></p>
                  </div>
                  <div class="flex items-center">
                    <div class="text-right mr-3">
                      <p class="text-sm font-semibold text-strong" x-text="formatCurrency(p.price_usd, 'USD')"></p>
                      <p class="text-xs" :class="p.unlimited_stock || p.stock > 0 ? 'text-emerald-600' : 'text-rose-600'" x-text="p.unlimited_stock ? '∞' : (p.stock + ' disp.')"></p>
                    </div>
                    <div x-show="isProductInOrder(p.id)" class="text-indigo-500" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-50" x-transition:enter-end="opacity-100 scale-100">
                      <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                      </svg>
                    </div>
                  </div>
                </button>
              </template>
            </div>
          </div>

          <!-- ITEMS -->
          <div class="rounded-xl bg-[var(--bg-surface)] p-5 shadow-sm border border-[var(--border-subtle)]" x-show="activeOrder && activeOrder.items.length > 0">
            <h3 class="mb-3 text-sm font-semibold text-strong uppercase tracking-wide">Detalle</h3>
            <div class="overflow-x-auto">
              <table class="min-w-full text-sm text-strong">
                <thead>
                  <tr class="text-left text-subtle">
                    <th class="px-2 py-2">Producto</th>
                    <th class="px-2 py-2 w-28">Cant.</th>
                    <th class="px-2 py-2 w-28">P. USD</th>
                    <th class="px-2 py-2 w-28">P. Bs</th>
                    <th class="px-2 py-2 w-28">Total USD</th>
                    <th class="px-2 py-2 w-28">Total Bs</th>
                    <th class="px-2 py-2 w-12"></th>
                  </tr>
                </thead>
                <tbody>
                  <template x-for="(it, i) in activeOrder.items" :key="i">
                    <tr class="border-t border-[var(--border-subtle)]">
                      <td class="px-2 py-2">
                        <div class="font-medium" x-text="it.name"></div>
                        <div class="text-xs text-subtle" x-text="'SKU: ' + (it.sku || '-')"></div>
                        <input type="hidden" :name="`items[${i}][product_id]`" :value="it.product_id">
                        <input type="hidden" :name="`items[${i}][quantity]`" :value="it.quantity">
                      </td>
                      <td class="px-2 py-2">
                        <div class="flex items-center gap-2">
                          <button type="button" class="rounded-lg border border-[var(--border-subtle)] px-2 py-1" @click="decrementItem(i)">-</button>
                          <input type="number" min="1" :max="it.unlimited_stock ? null : it.stock" :value="it.quantity" @change="updateItem(i, $event.target.value)" class="w-16 rounded-lg border-[var(--border-subtle)] bg-[var(--bg-page)] text-center focus:border-indigo-500 focus:ring-indigo-500">
                          <button type="button" class="rounded-lg border border-[var(--border-subtle)] px-2 py-1" @click="incrementItem(i)">+</button>
                        </div>
                      </td>
                      <td class="px-2 py-2" x-text="formatCurrency(it.unit_price_usd, 'USD')"></td>
                      <td class="px-2 py-2" x-text="formatCurrency(it.unit_price_bs, 'VES')"></td>
                      <td class="px-2 py-2 font-semibold" x-text="formatCurrency(it.quantity * it.unit_price_usd, 'USD')"></td>
                      <td class="px-2 py-2 font-semibold" x-text="formatCurrency(it.quantity * it.unit_price_bs, 'VES')"></td>
                      <td class="px-2 py-2">
                        <button type="button" class="text-rose-600 hover:underline" @click="removeItem(i)">Quitar</button>
                      </td>
                    </tr>
                  </template>
                </tbody>
              </table>
            </div>
          </div>

          <!-- NOTAS -->
          <div class="rounded-xl bg-[var(--bg-surface)] p-5 shadow-sm border border-[var(--border-subtle)]">
            <label class="block text-xs font-semibold uppercase text-subtle">Notas</label>
            <textarea name="notes" x-model="activeOrder.notes" rows="3" class="mt-1 w-full rounded-xl border-[var(--border-subtle)] bg-[var(--bg-page)] text-strong text-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Observaciones de la venta..."></textarea>
          </div>
        </div>

        <!-- Columna derecha: Cobro/Checkout -->
        <div class="space-y-6">
          <!-- PAGOS -->
          <div class="rounded-xl bg-[var(--bg-surface)] p-5 shadow-sm border border-[var(--border-subtle)]">
            <div class="flex items-center justify-between mb-4">
              <h3 class="text-sm font-semibold text-strong uppercase tracking-wide">Pagos</h3>
              <span class="text-xs text-subtle" x-text="'Tasa: ' + rate"></span>
            </div>
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
              <template x-for="m in methods" :key="m.key">
                <button type="button" @click="selectMethod(m.key)" class="flex flex-col items-center justify-center rounded-xl border-2 p-3 text-sm font-medium transition" :class="activeOrder.paymentForm.method === m.key ? 'border-indigo-500 text-indigo-600 bg-indigo-100 dark:bg-indigo-500/20 dark:border-indigo-400 dark:text-indigo-300' : 'border-[var(--border-subtle)] text-subtle hover:bg-[var(--bg-surface-hover)]'">
                  <div class="text-2xl" x-text="m.currency === 'USD' ? '💵' : '💰'"></div>
                  <span x-text="m.label"></span>
                  <span class="text-xs text-subtle" x-text="m.currency"></span>
                </button>
              </template>
            </div>

            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2" x-show="activeMethod()">
              <div>
                <label class="block text-xs font-semibold uppercase text-subtle">Monto</label>
                <div class="relative">
                  <input type="number" step="0.01" x-model.number="activeOrder.paymentForm.amount" class="mt-1 w-full rounded-xl border-[var(--border-subtle)] bg-[var(--bg-page)] text-strong ps-10 text-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="0.00">
                  <span class="absolute left-3 top-2.5 text-subtle text-sm" x-text="activeMethodCurrency()"></span>
                </div>
              </div>
              <div>
                <label class="block text-xs font-semibold uppercase text-subtle">Equivalente</label>
                <p class="mt-2 text-sm font-semibold text-strong" x-text="activeMethodCurrency() === 'USD' ? formatCurrency((activeOrder.paymentForm.amount || 0) * rate, 'VES') : formatCurrency((activeOrder.paymentForm.amount || 0) / rate, 'USD')"></p>
              </div>

              <div class="sm:col-span-2">
                <label class="block text-xs font-semibold uppercase text-subtle">Referencia</label>
                <input type="text" x-model="activeOrder.paymentForm.reference" maxlength="60" class="mt-1 w-full rounded-xl border-[var(--border-subtle)] bg-[var(--bg-page)] text-strong text-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Ref. bancaria / serial / nota">
              </div>

              {{-- INICIO DE LA CORRECCIÓN --}}
              <div class="sm:col-span-2 grid grid-cols-2 gap-3">
                <button type="button" @click="useRemainder()" class="w-full text-center rounded-xl border border-indigo-500 bg-indigo-50 text-indigo-600 dark:bg-indigo-500/10 dark:text-indigo-400 px-4 py-2 text-sm font-semibold hover:bg-indigo-100 dark:hover:bg-indigo-500/20 transition">
                  Usar restante
                </button>
                <button type="button" @click="addPayment()" class="w-full rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700 transition">
                  💸 Agregar pago
                </button>
              </div>
              {{-- FIN DE LA CORRECCIÓN --}}
            </div>

            <div class="mt-4 space-y-2" x-show="activeOrder && activeOrder.payments.length > 0">
              <template x-for="(p, i) in activeOrder.payments" :key="i">
                <div class="rounded-xl border border-[var(--border-subtle)] bg-[var(--bg-page)] px-3 py-2 flex justify-between items-center">
                  <div>
                    <p class="font-medium text-strong" x-text="p.label + ' (' + p.currency + ')'"></p>
                    <p class="text-xs text-subtle" x-text="p.reference || 'N/A'"></p>
                  </div>
                  <div class="text-right">
                    <p class="text-sm font-semibold text-strong" x-text="formatCurrency(p.amount_usd, 'USD')"></p>
                    <button type="button" @click="removePayment(i)" class="text-rose-500 hover:text-rose-700 text-xs mt-1">Eliminar</button>
                  </div>
                  <input type="hidden" :name="`payments[${i}][method]`" :value="p.method">
                  <input type="hidden" :name="`payments[${i}][amount_usd]`" :value="p.amount_usd">
                  <input type="hidden" :name="`payments[${i}][amount_bs]`" :value="p.amount_bs">
                  <input type="hidden" :name="`payments[${i}][reference]`" :value="p.reference">
                </div>
              </template>
            </div>
          </div>

          <!-- TOTALES + Checkout -->
          <div class="rounded-xl bg-[var(--bg-surface)] p-5 shadow-sm border border-[var(--border-subtle)] space-y-3">
            <h3 class="text-sm font-semibold text-strong uppercase tracking-wide">Resumen</h3>
            <dl class="space-y-1 text-sm">
              <div class="flex justify-between">
                <dt class="text-subtle">Total USD</dt>
                <dd class="font-semibold text-strong" x-text="formatCurrency(totalUsd(), 'USD')"></dd>
              </div>
              <div class="flex justify-between">
                <dt class="text-subtle">Total Bs</dt>
                <dd class="font-semibold text-strong" x-text="formatCurrency(totalBs(), 'VES')"></dd>
              </div>
              <div class="flex justify-between">
                <dt class="text-subtle">Pagado USD</dt>
                <dd class="text-strong" x-text="formatCurrency(totalPaidUsd(), 'USD')"></dd>
              </div>
              <div class="mt-2 flex justify-between border-t border-[var(--border-subtle)] pt-2">
                <dt class="text-strong">Diferencia</dt>
                <dd class="font-semibold" :class="differenceUsd() > 0 ? 'text-rose-600' : 'text-emerald-600'" x-text="formatCurrency(differenceUsd(), 'USD')"></dd>
              </div>
              <div class="flex justify-between" x-show="activeOrder && activeOrder.isCredit && creditUsd() > 0">
                <dt class="text-strong">Saldo a crédito</dt>
                <dd class="font-semibold text-indigo-600" x-text="formatCurrency(creditUsd(), 'USD')"></dd>
              </div>
            </dl>

            <!-- === CAMBIO / VUELTO (UI REDISEÑADO) === -->
            <template x-if="hasChange()">
              <div class="border-t border-[var(--border-subtle)] pt-4 mt-4 space-y-5">
                <!-- Header principal -->
                <div class="flex items-start justify-between gap-3">
                  <div>
                    <p class="text-xs text-subtle">El cambio total</p>
                    <div class="flex items-baseline gap-2">
                      <p class="text-3xl font-bold text-indigo-600 dark:text-indigo-400" x-text="formatCurrency(changeUsd(), 'USD')"></p>
                      <span class="text-sm text-subtle" x-text="'(≈ ' + formatCurrency(eqUsdToBs(changeUsd()), 'VES') + ')'"></span>
                    </div>
                  </div>

                  <!-- Segment control -->
                  <div class="flex items-center rounded-full p-1 bg-[var(--bg-surface-hover)] border border-[var(--border-subtle)]">
                    <button
                      type="button"
                      @click="setChange('return')"
                      :class="{'bg-[var(--bg-page)] text-indigo-600 dark:text-indigo-300 shadow': activeOrder.changeOption === 'return'}"
                      class="px-4 py-1.5 text-xs font-semibold rounded-full text-subtle hover:bg-[var(--bg-page)] transition">Entregar</button>
                    <button
                      type="button"
                      @click="setChange('credit')"
                      :class="{'bg-[var(--bg-page)] text-indigo-600 dark:text-indigo-300 shadow': activeOrder.changeOption === 'credit'}"
                      class="px-4 py-1.5 text-xs font-semibold rounded-full text-subtle hover:bg-[var(--bg-page)] transition">A favor</button>
                    <button
                      type="button"
                      @click="setChange('mixed')"
                      :class="{'bg-[var(--bg-page)] text-indigo-600 dark:text-indigo-300 shadow': activeOrder.changeOption === 'mixed'}"
                      class="px-4 py-1.5 text-xs font-semibold rounded-full text-subtle hover:bg-[var(--bg-page)] transition">Mixto</button>
                  </div>
                </div>

                <!-- Barra de progreso de distribución -->
                <div class="space-y-1">
                  <div class="flex justify-between text-xs">
                    <span class="text-subtle">Distribuido</span>
                    <span class="text-strong"
                      x-text="formatCurrency(changeBreakdownTotalUsd(), 'USD') + ' / ' + formatCurrency(changeUsd(), 'USD')">
                    </span>
                  </div>
                  <div class="h-2 w-full rounded-full bg-[var(--bg-surface-hover)] overflow-hidden border border-[var(--border-subtle)]">
                    <div class="h-full bg-indigo-500 transition-all"
                      :style="`width: ${Math.min(100, Math.max(0, (changeBreakdownTotalUsd() / Math.max(0.01, changeUsd())) * 100)).toFixed(0)}%`">
                    </div>
                  </div>
                  <p class="text-[11px]" :class="changeBreakdownValid() ? 'text-subtle' : 'text-rose-600'"
                    x-text="changeWarningMessage()"></p>
                </div>

                <!-- Aviso de método requerido -->
                <div x-show="!changeMethodsValid()"
                  class="rounded-lg border border-rose-500 bg-rose-50 p-3 text-center text-xs font-semibold text-rose-700 dark:bg-rose-500/10 dark:text-rose-400"
                  x-transition>
                  Selecciona el método de entrega del vuelto.
                </div>

                <!-- Si es solo a crédito, no se muestran tarjetas -->
                <template x-if="activeOrder.changeOption === 'credit'">
                  <div class="rounded-lg border border-[var(--border-subtle)] bg-[var(--bg-surface-hover)] p-3 text-sm">
                    <p class="text-strong">
                      Se acreditará <span class="font-semibold" x-text="formatCurrency(changeUsd(), 'USD')"></span>
                      <span class="text-subtle" x-text="'(≈ ' + formatCurrency(eqUsdToBs(changeUsd()), 'VES') + ')'"></span> a favor del cliente.
                    </p>
                  </div>
                </template>

                <!-- Tarjetas: Devolver en USD / Bs -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4" x-show="activeOrder.changeOption !== 'credit'">
                  <!-- Tarjeta USD -->
                  <div class="rounded-xl border p-4 bg-[var(--bg-surface)]"
                    :class="activeOrder && (+activeOrder.changeReturnUsd > 0) && !activeOrder.changeReturnUsdMethod ? 'border-rose-500 ring-1 ring-rose-400' : 'border-[var(--border-subtle)]'">
                    <div class="flex items-center justify-between mb-3">
                      <h4 class="text-base font-semibold text-strong">Devolver en USD</h4>
                      <div class="flex gap-2">
                        <button type="button" @click="activeOrder.changeReturnUsd = 0; activeOrder.changeReturnUsdMethod = ''"
                          class="text-xs text-subtle hover:underline">Limpiar</button>
                        <button type="button" @click="completeReturn('USD')"
                          class="text-xs rounded-lg border px-2.5 py-1 border-[var(--border-subtle)] hover:bg-[var(--bg-page)] text-subtle">
                          Completar
                        </button>
                      </div>
                    </div>

                    <div class="grid grid-cols-[1fr_auto] gap-3 items-end">
                      <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-subtle">USD</span>
                        <input type="number" step="0.01" min="0"
                          x-model.number="activeOrder.changeReturnUsd"
                          class="w-full pl-12 pr-4 py-2 rounded-lg text-sm font-semibold text-right bg-[var(--bg-page)] border border-[var(--border-subtle)] focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-strong placeholder-subtle">
                      </div>
                      <span class="text-xs text-subtle whitespace-nowrap"
                        x-text="'≈ ' + formatCurrency(eqUsdToBs(activeOrder.changeReturnUsd || 0), 'VES')"></span>
                    </div>

                    <!-- Acciones rápidas -->
                    <div class="mt-3 flex flex-wrap gap-2">
                      <button type="button" @click="activeOrder.changeReturnUsd = +(activeOrder.changeReturnUsd || 0) + 1" class="px-2 py-1 rounded-md text-xs border border-[var(--border-subtle)] hover:bg-[var(--bg-surface-hover)]">+1</button>
                      <button type="button" @click="activeOrder.changeReturnUsd = +(activeOrder.changeReturnUsd || 0) + 5" class="px-2 py-1 rounded-md text-xs border border-[var(--border-subtle)] hover:bg-[var(--bg-surface-hover)]">+5</button>
                      <button type="button" @click="activeOrder.changeReturnUsd = +(activeOrder.changeReturnUsd || 0) + 10" class="px-2 py-1 rounded-md text-xs border border-[var(--border-subtle)] hover:bg-[var(--bg-surface-hover)]">+10</button>
                      <button type="button" @click="activeOrder.changeReturnUsd = changeUsd(); activeOrder.changeReturnBs = 0"
                        class="px-2 py-1 rounded-md text-xs border border-indigo-500 text-indigo-600 bg-indigo-50 dark:bg-indigo-500/10 dark:text-indigo-300 hover:bg-indigo-100">
                        Todo en USD
                      </button>
                    </div>

                    <!-- Métodos USD -->
                    <div class="mt-4 grid grid-cols-2 gap-2">
                      <template x-for="m in methodsByCurrency('USD')" :key="m.key">
                        <button type="button"
                          @click="(+activeOrder.changeReturnUsd > 0) && (activeOrder.changeReturnUsdMethod = m.key)"
                          :class="activeOrder.changeReturnUsdMethod === m.key ? 'border-indigo-500 bg-indigo-100 text-indigo-700 dark:bg-indigo-500/20 dark:text-indigo-200' : 'border-[var(--border-subtle)] text-strong hover:bg-[var(--bg-surface-hover)]'"
                          class="w-full text-center p-2 rounded-lg text-xs font-semibold border transition">
                          <span x-text="m.label"></span>
                        </button>
                      </template>
                    </div>
                  </div>

                  <!-- Tarjeta Bs -->
                  <div class="rounded-xl border p-4 bg-[var(--bg-surface)]"
                    :class="activeOrder && (+activeOrder.changeReturnBs > 0) && !activeOrder.changeReturnBsMethod ? 'border-rose-500 ring-1 ring-rose-400' : 'border-[var(--border-subtle)]'">
                    <div class="flex items-center justify-between mb-3">
                      <h4 class="text-base font-semibold text-strong">Devolver en Bs</h4>
                      <div class="flex gap-2">
                        <button type="button" @click="activeOrder.changeReturnBs = 0; activeOrder.changeReturnBsMethod = ''"
                          class="text-xs text-subtle hover:underline">Limpiar</button>
                        <button type="button" @click="completeReturn('VES')"
                          class="text-xs rounded-lg border px-2.5 py-1 border-[var(--border-subtle)] hover:bg-[var(--bg-page)] text-subtle">
                          Completar
                        </button>
                      </div>
                    </div>

                    <div class="grid grid-cols-[1fr_auto] gap-3 items-end">
                      <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-subtle">Bs</span>
                        <input type="number" step="0.01" min="0"
                          x-model.number="activeOrder.changeReturnBs"
                          class="w-full pl-10 pr-4 py-2 rounded-lg text-sm font-semibold text-right bg-[var(--bg-page)] border border-[var(--border-subtle)] focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-strong placeholder-subtle">
                      </div>
                      <span class="text-xs text-subtle whitespace-nowrap"
                        x-text="'≈ ' + formatCurrency(eqBsToUsd(activeOrder.changeReturnBs || 0), 'USD')"></span>
                    </div>

                    <!-- Acciones rápidas -->
                    <div class="mt-3 flex flex-wrap gap-2">
                      <button type="button" @click="activeOrder.changeReturnBs = +(activeOrder.changeReturnBs || 0) + 10" class="px-2 py-1 rounded-md text-xs border border-[var(--border-subtle)] hover:bg-[var(--bg-surface-hover)]">+10 Bs</button>
                      <button type="button" @click="activeOrder.changeReturnBs = +(activeOrder.changeReturnBs || 0) + 50" class="px-2 py-1 rounded-md text-xs border border-[var(--border-subtle)] hover:bg-[var(--bg-surface-hover)]">+50 Bs</button>
                      <button type="button" @click="activeOrder.changeReturnBs = +(activeOrder.changeReturnBs || 0) + 100" class="px-2 py-1 rounded-md text-xs border border-[var(--border-subtle)] hover:bg-[var(--bg-surface-hover)]">+100 Bs</button>
                      <button type="button"
                        @click="activeOrder.changeReturnBs = eqUsdToBs(changeUsd()); activeOrder.changeReturnUsd = 0"
                        class="px-2 py-1 rounded-md text-xs border border-indigo-500 text-indigo-600 bg-indigo-50 dark:bg-indigo-500/10 dark:text-indigo-300 hover:bg-indigo-100">
                        Todo en Bs
                      </button>
                    </div>

                    <!-- Métodos Bs -->
                    <div class="mt-4 grid grid-cols-2 gap-2">
                      <template x-for="m in methodsByCurrency('VES')" :key="m.key">
                        <button type="button"
                          @click="(+activeOrder.changeReturnBs > 0) && (activeOrder.changeReturnBsMethod = m.key)"
                          :class="activeOrder.changeReturnBsMethod === m.key ? 'border-indigo-500 bg-indigo-100 text-indigo-700 dark:bg-indigo-500/20 dark:text-indigo-200' : 'border-[var(--border-subtle)] text-strong hover:bg-[var(--bg-surface-hover)]'"
                          class="w-full text-center p-2 rounded-lg text-xs font-semibold border transition">
                          <span x-text="m.label"></span>
                        </button>
                      </template>
                    </div>
                  </div>
                </div>
              </div>
            </template>
            <!-- === FIN CAMBIO / VUELTO === -->


            <div class="mt-2 space-y-2">
              <label class="flex items-center gap-2 text-sm text-strong">
                <input type="checkbox" name="is_credit" x-model="activeOrder.isCredit" class="rounded text-indigo-600 focus:ring-indigo-500 bg-transparent border-[var(--border-subtle)]">
                Venta a crédito
              </label>
              <div x-show="activeOrder && activeOrder.isCredit" x-transition>
                <label class="block text-xs font-semibold uppercase text-subtle">Fecha de vencimiento</label>
                <input type="date" name="due_date" x-model="activeOrder.dueDate" class="mt-1 w-full rounded-xl border-[var(--border-subtle)] bg-[var(--bg-page)] text-strong text-sm focus:border-indigo-500 focus:ring-indigo-500">
              </div>
            </div>

            <!-- Inputs ocultos para cambio -->
            <input type="hidden" name="change_option" :value="activeOrder ? activeOrder.changeOption : 'return'">
            <input type="hidden" name="change_return_usd" :value="activeOrder ? activeOrder.changeReturnUsd : 0">
            <input type="hidden" name="change_return_bs" :value="activeOrder ? activeOrder.changeReturnBs : 0">
            <input type="hidden" name="change_credit_usd" :value="activeOrder ? activeOrder.changeCreditUsd : 0">
            <input type="hidden" name="change_credit_bs" :value="activeOrder ? activeOrder.changeCreditBs : 0">
            <input type="hidden" name="change_return_usd_method" :value="activeOrder && activeOrder.changeReturnUsd > 0 ? activeOrder.changeReturnUsdMethod : ''">
            <input type="hidden" name="change_return_bs_method" :value="activeOrder && activeOrder.changeReturnBs > 0 ? activeOrder.changeReturnBsMethod : ''">
          </div>
        </div>
      </div>

      <div class="flex items-center justify-end gap-3 pt-6 border-t border-[var(--border-subtle)]">
        <a href="{{ route('cajera.dashboard') }}" class="btn-secondary">Cancelar</a>
        <button type="submit" :disabled="!canSubmit()" class="btn-primary disabled:opacity-50 disabled:cursor-not-allowed">
          <span x-text="submitButtonText()">Guardar venta</span>
        </button>
      </div>
    </form>

    <!-- Modal para Búsqueda de Clientes -->
    <div x-show="customerModalOpen" @keydown.escape.window="closeCustomerModal()" class="fixed inset-0 z-50 flex items-center justify-center" x-cloak>
      <div x-show="customerModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="modal-backdrop fixed inset-0"></div>
      <div x-show="customerModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" @click.away="closeCustomerModal()"
        class="modal-content relative w-full max-w-2xl rounded-xl bg-[var(--bg-surface)] border border-[var(--border-subtle)] shadow-xl p-6">
        <h3 class="text-lg font-semibold text-strong mb-4">Buscar Cliente</h3>
        <input type="text" x-model="customerSearchTerm" placeholder="Buscar por nombre, RIF o teléfono..." class="w-full rounded-xl border-[var(--border-subtle)] bg-[var(--bg-page)] text-strong text-sm focus:border-indigo-500 focus:ring-indigo-500 mb-4">

        <div class="max-h-96 overflow-y-auto space-y-2 pr-2">
          <template x-if="customersLoading">
            <p class="text-subtle text-center py-4">Cargando clientes...</p>
          </template>
          <template x-if="!customersLoading">
            <template x-for="customer in filteredCustomers" :key="customer.id">
              <button @click="selectCustomer(customer)" class="w-full text-left p-3 rounded-lg hover:bg-[var(--bg-surface-hover)] transition-colors">
                <p class="font-semibold text-strong" x-text="customer.name"></p>
                <p class="text-sm text-subtle" x-text="`${customer.document_type}-${customer.document_number} | ${customer.phone || 'Sin teléfono'}`"></p>
              </button>
            </template>
          </template>
        </div>
      </div>
    </div>

    <!-- Modal de Confirmación para Eliminar Orden -->
    <div x-show="confirmModalOpen" @keydown.escape.window="confirmModalOpen = false" class="fixed inset-0 z-50 flex items-center justify-center" x-cloak>
      <div x-show="confirmModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="modal-backdrop fixed inset-0"></div>
      <div x-show="confirmModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
        @click.away="confirmModalOpen = false"
        class="modal-content relative w-full max-w-md rounded-xl bg-[var(--bg-surface)] border border-[var(--border-subtle)] shadow-xl p-6 text-center">
        <h3 class="text-lg font-semibold text-strong mb-2">¿Confirmar eliminación?</h3>
        <p class="text-subtle mb-6">Esta acción no se puede deshacer.</p>
        <div class="flex justify-center gap-4">
          <button type="button" @click="confirmModalOpen = false" class="btn-secondary">Cancelar</button>
          <button type="button" @click="executeRemoveOrder()" class="btn-danger">Sí, eliminar</button>
        </div>
      </div>
    </div>

  </div>

  <script>
    document.addEventListener('alpine:init', () => {
      Alpine.data('multiOrderManager', (config) => ({
        // CONFIG
        products: config.products || [],
        methods: config.methods || [],
        rate: Number(config.rate || 0),
        lookupUrl: config.lookupUrl,
        listCustomersUrl: config.listCustomersUrl,

        // ESTADO
        orders: [],
        activeOrderId: null,
        searchTerm: '',

        // Modal de Clientes
        customerModalOpen: false,
        allCustomers: [],
        customersLoading: false,
        customerSearchTerm: '',

        // Modal de Confirmación
        confirmModalOpen: false,
        orderToRemoveId: null,

        init() {
          // Limpiar borradores finalizados
          const urlParams = new URLSearchParams(window.location.search);
          const clearedDraftId = urlParams.get('draft_cleared');
          if (clearedDraftId) {
            let saved = this.getSavedOrders();
            saved = saved.filter(o => o.id !== clearedDraftId);
            localStorage.setItem('pendingOrders', JSON.stringify(saved));
            window.history.replaceState({}, document.title, window.location.pathname);
          }

          // Cargar órdenes pendientes
          const savedOrders = this.getSavedOrders();
          if (savedOrders.length > 0) {
            this.orders = savedOrders;
            this.activeOrderId = this.orders[0].id;
          } else {
            this.addOrder();
          }

          this.$watch('orders', Alpine.debounce((value) => {
            localStorage.setItem('pendingOrders', JSON.stringify(value));
          }, 300));

          this.$watch('activeOrder.customer.documentNumber', (newVal, oldVal) => {
            if (this.activeOrder && !this.activeOrder._manuallySelected) {
              this.lookupCustomer();
            }
          });
          this.$watch('activeOrder.customer.documentType', (newVal, oldVal) => {
            if (this.activeOrder && !this.activeOrder._manuallySelected) {
              this.lookupCustomer();
            }
          });
          // Cuando aparezca un cambio y no haya distribución, asumir "Entregar" todo en USD.
          this.$watch(() => this.hasChange(), (newVal) => {
            if (newVal && this.activeOrder && !this.hasAnyChangeDistribution()) {
              // Coloca todo el cambio en USD (la cajera podrá moverlo a Bs si quiere)
              const ch = this.changeUsd();
              this.activeOrder.changeOption = 'return';
              this.activeOrder.changeReturnUsd = ch;
              this.activeOrder.changeReturnBs = 0;
              // Limpia métodos (forzar a que los seleccione)
              this.activeOrder.changeReturnUsdMethod = '';
              this.activeOrder.changeReturnBsMethod = '';
            }
          });

        },

        getSavedOrders() {
          try {
            const orders = JSON.parse(localStorage.getItem('pendingOrders') || '[]');
            return orders.map(o => ({
              ...this.createEmptyOrder(),
              ...o
            }));
          } catch (e) {
            return [];
          }
        },

        get activeOrder() {
          return this.orders.find(o => o.id === this.activeOrderId) || null;
        },

        hasAnyChangeDistribution() {
          if (!this.activeOrder) return false;
          const o = this.activeOrder;
          return (+o.changeReturnUsd > 0) || (+o.changeReturnBs > 0) || (+o.changeCreditUsd > 0) || (+o.changeCreditBs > 0);
        },


        createEmptyOrder() {
          return {
            id: crypto.randomUUID(),
            customer: {
              name: '',
              documentType: 'V',
              documentNumber: '',
              phone: '',
              address: '',
              email: ''
            },
            items: [],
            payments: [],
            paymentForm: {
              method: '',
              amount: '',
              reference: ''
            },
            notes: '',
            isCredit: false,
            dueDate: '',
            customerPanelOpen: false,
            customerLookupLoading: false,
            _autoFilled: false,
            _lastLookupKey: '',
            _manuallySelected: false,
            changeOption: 'return',
            changeReturnUsd: 0,
            changeReturnBs: 0,
            changeCreditUsd: 0,
            changeCreditBs: 0,
            changeReturnUsdMethod: '',
            changeReturnBsMethod: '',
          };
        },

        // MANEJO DE ÓRDENES
        addOrder() {
          const newOrder = this.createEmptyOrder();
          this.orders.push(newOrder);
          this.activeOrderId = newOrder.id;
        },
        selectOrder(id) {
          this.activeOrderId = id;
        },
        confirmRemoveOrder(id) {
          this.orderToRemoveId = id;
          this.confirmModalOpen = true;
        },
        executeRemoveOrder() {
          if (!this.orderToRemoveId) return;
          const id = this.orderToRemoveId;
          const index = this.orders.findIndex(o => o.id === id);
          if (index > -1) {
            this.orders.splice(index, 1);
            if (this.orders.length === 0) {
              this.addOrder();
            } else if (this.activeOrderId === id) {
              this.activeOrderId = this.orders[Math.max(0, index - 1)].id;
            }
          }
          this.confirmModalOpen = false;
          this.orderToRemoveId = null;
        },
        getOrderDisplayName(order) {
          if (order.customer && order.customer.name) return order.customer.name.split(' ')[0];
          const index = this.orders.findIndex(o => o.id === order.id);
          return `Orden #${index + 1}`;
        },

        // LÓGICA DE CLIENTES
        toggleCustomerPanel() {
          if (this.activeOrder) this.activeOrder.customerPanelOpen = !this.activeOrder.customerPanelOpen;
        },
        async openCustomerModal() {
          if (!this.listCustomersUrl) {
            alert('La funcionalidad de búsqueda de clientes no está configurada.');
            return;
          }
          this.customerModalOpen = true;
          if (this.allCustomers.length === 0) {
            this.customersLoading = true;
            try {
              const res = await fetch(this.listCustomersUrl);
              const data = await res.json();
              this.allCustomers = data.customers || [];
            } catch (e) {
              console.error(e);
              alert('No se pudo cargar la lista de clientes.');
            } finally {
              this.customersLoading = false;
            }
          }
        },
        closeCustomerModal() {
          this.customerModalOpen = false;
        },
        get filteredCustomers() {
          if (!this.customerSearchTerm) return this.allCustomers;
          const term = this.customerSearchTerm.toLowerCase();
          return this.allCustomers.filter(c =>
            c.name?.toLowerCase().includes(term) ||
            c.document_number?.includes(term) ||
            c.phone?.includes(term)
          );
        },
        selectCustomer(customer) {
          if (!this.activeOrder) return;
          this.activeOrder.customer.name = customer.name;
          this.activeOrder.customer.documentType = customer.document_type;
          this.activeOrder.customer.documentNumber = customer.document_number;
          this.activeOrder.customer.phone = customer.phone;
          this.activeOrder.customer.address = customer.address;
          this.activeOrder.customer.email = customer.email;
          this.activeOrder._manuallySelected = true;
          this.activeOrder.customerPanelOpen = true;
          this.closeCustomerModal();
        },
        async lookupCustomer() {
          if (!this.activeOrder) return;
          const raw = (this.activeOrder.customer.documentNumber || '').toString().replace(/\D/g, '');
          if (!raw || raw.length < 1) return;
          const key = `${this.activeOrder.customer.documentType}|${raw}`;
          if (key === this.activeOrder._lastLookupKey) return;
          this.activeOrder._lastLookupKey = key;
          this.activeOrder.customerLookupLoading = true;
          const url = new URL(this.lookupUrl, window.location.origin);
          url.searchParams.set('type', this.activeOrder.customer.documentType);
          url.searchParams.set('number', raw);
          try {
            const res = await fetch(url.toString(), {
              headers: {
                'Accept': 'application/json'
              }
            });
            if (!res.ok) return;
            const data = await res.json();
            const payload = data?.customer;
            if (payload) {
              const keep = (val, incoming) => (val && !this.activeOrder._autoFilled ? val : (incoming || val || ''));
              this.activeOrder.customer.name = keep(this.activeOrder.customer.name, payload.name);
              this.activeOrder.customer.phone = keep(this.activeOrder.customer.phone, payload.phone);
              this.activeOrder.customer.address = keep(this.activeOrder.customer.address, payload.address);
              this.activeOrder.customer.email = keep(this.activeOrder.customer.email, payload.email);
              this.activeOrder._autoFilled = true;
              this.activeOrder.customerPanelOpen = true;
            } else {
              this.activeOrder._autoFilled = false;
            }
          } catch (e) {
            console.error(e)
          } finally {
            if (this.activeOrder) this.activeOrder.customerLookupLoading = false;
          }
        },
        documentDisplay() {
          if (!this.activeOrder?.customer) return '';
          return `${this.activeOrder.customer.documentType}-${this.activeOrder.customer.documentNumber}`;
        },

        // CÁLCULOS
        formatCurrency(val, currency = 'USD') {
          return new Intl.NumberFormat('es-VE', {
            style: 'currency',
            currency,
            currencyDisplay: 'code'
          }).format(Number(val) || 0).replace('VES', 'Bs');
        },
        eqUsdToBs(val) {
          return (Number(val) || 0) * this.rate;
        },
        eqBsToUsd(val) {
          return (Number(val) || 0) / this.rate;
        },
        totalUsd() {
          return this.activeOrder?.items.reduce((s, it) => s + (it.quantity * it.unit_price_usd), 0) || 0;
        },
        totalBs() {
          return this.activeOrder?.items.reduce((s, it) => s + (it.quantity * it.unit_price_bs), 0) || 0;
        },
        totalPaidUsd() {
          return this.activeOrder?.payments.reduce((s, p) => s + Number(p.amount_usd), 0) || 0;
        },
        differenceUsd() {
          return this.totalUsd() - this.totalPaidUsd();
        },
        hasChange() {
          return this.differenceUsd() < -0.01;
        },
        creditUsd() {
          return Math.max(0, this.differenceUsd());
        },
        changeUsd() {
          return Math.abs(this.differenceUsd());
        },

        // PRODUCTOS
        // {{-- INICIO DE LA CORRECCIÓN --}}
        isProductInOrder(productId) {
          if (!this.activeOrder) return false;
          return this.activeOrder.items.some(item => item.product_id === productId);
        },
        // {{-- FIN DE LA CORRECCIÓN --}}
        filteredProducts() {
          if (!this.searchTerm) return this.products.slice(0, 15);
          const term = this.searchTerm.toLowerCase();
          return this.products.filter(p => p.name.toLowerCase().includes(term) || (p.sku && p.sku.toLowerCase().includes(term))).slice(0, 15);
        },
        addItem(product) {
          if (!this.activeOrder) return;
          const existing = this.activeOrder.items.find(it => it.product_id === product.id);
          if (existing) {
            existing.quantity++;
          } else {
            this.activeOrder.items.push({
              product_id: product.id,
              name: product.name,
              sku: product.sku,
              stock: product.stock,
              unlimited_stock: product.unlimited_stock,
              quantity: 1,
              unit_price_usd: product.price_usd,
              unit_price_bs: product.price_bs,
            });
          }
        },
        quickAdd(p) {
          this.addItem(p);
          this.searchTerm = '';
        },
        quickAddFirst() {
          const r = this.filteredProducts();
          if (r.length > 0) this.quickAdd(r[0]);
        },
        removeItem(i) {
          this.activeOrder?.items.splice(i, 1);
        },
        updateItem(i, qty) {
          if (this.activeOrder) this.activeOrder.items[i].quantity = Math.max(1, Number(qty) || 1);
        },
        incrementItem(i) {
          if (this.activeOrder) this.activeOrder.items[i].quantity++;
        },
        decrementItem(i) {
          if (this.activeOrder) {
            if (this.activeOrder.items[i].quantity > 1) this.activeOrder.items[i].quantity--;
            else this.removeItem(i);
          }
        },

        // PAGOS
        activeMethod() {
          return this.activeOrder ? this.methods.find(m => m.key === this.activeOrder.paymentForm.method) : null;
        },
        activeMethodCurrency() {
          return this.activeMethod()?.currency || '';
        },
        methodsByCurrency(curr) {
          return this.methods.filter(m => m.currency === curr);
        },
        selectMethod(key) {
          if (this.activeOrder) {
            this.activeOrder.paymentForm.method = key;
            this.activeOrder.paymentForm.amount = '';
          }
        },
        useRemainder() {
          const r = this.differenceUsd();
          if (r > 0 && this.activeOrder) this.activeOrder.paymentForm.amount = (this.activeMethodCurrency() === 'USD' ? r : this.eqUsdToBs(r)).toFixed(2);
        },
        quickFill(val) {
          if (this.activeOrder) this.activeOrder.paymentForm.amount = (Number(this.activeOrder.paymentForm.amount) || 0) + val;
        },
        addPayment() {
          if (!this.activeOrder || !this.activeOrder.paymentForm.method || !this.activeOrder.paymentForm.amount || this.activeOrder.paymentForm.amount <= 0) return;
          const method = this.activeMethod();
          const amount = Number(this.activeOrder.paymentForm.amount);
          const isUsd = method.currency === 'USD';
          this.activeOrder.payments.push({
            method: method.key,
            label: method.label,
            currency: method.currency,
            amount_usd: isUsd ? amount : this.eqBsToUsd(amount),
            amount_bs: isUsd ? this.eqUsdToBs(amount) : amount,
            reference: this.activeOrder.paymentForm.reference || '',
          });
          this.activeOrder.paymentForm = {
            method: '',
            amount: '',
            reference: ''
          };
        },
        removePayment(i) {
          this.activeOrder?.payments.splice(i, 1);
        },

        // MANEJO DE CAMBIO
        setChange(option) {
          if (!this.activeOrder) return;
          this.activeOrder.changeOption = option;
          const change = this.changeUsd();
          if (option === 'credit') {
            this.activeOrder.changeReturnUsd = 0;
            this.activeOrder.changeReturnBs = 0;
            this.activeOrder.changeCreditUsd = change;
            this.activeOrder.changeCreditBs = this.eqUsdToBs(change);
          } else if (option === 'return') {
            this.activeOrder.changeCreditUsd = 0;
            this.activeOrder.changeCreditBs = 0;
            this.activeOrder.changeReturnUsd = change;
            this.activeOrder.changeReturnBs = this.eqUsdToBs(change);
          }
        },
        completeReturn(currency) {
          if (!this.activeOrder) return;
          const totalChange = this.changeUsd();
          if (currency === 'USD') {
            const remainingBsAsUsd = this.eqBsToUsd(this.activeOrder.changeReturnBs || 0);
            this.activeOrder.changeReturnUsd = totalChange - remainingBsAsUsd;
          } else {
            const remainingUsdAsBs = this.eqUsdToBs(this.activeOrder.changeReturnUsd || 0);
            this.activeOrder.changeReturnBs = this.eqUsdToBs(totalChange) - remainingUsdAsBs;
          }
        },
        changeBreakdownTotalUsd() {
          if (!this.activeOrder) return 0;
          const o = this.activeOrder;
          const returnTotal = (o.changeReturnUsd || 0) + this.eqBsToUsd(o.changeReturnBs || 0);
          const creditTotal = (o.changeCreditUsd || 0) + this.eqBsToUsd(o.changeCreditBs || 0);
          if (o.changeOption === 'return') return returnTotal;
          if (o.changeOption === 'credit') return creditTotal;
          return returnTotal + creditTotal;
        },
        changeBreakdownValid() {
          if (!this.activeOrder) return false;
          return Math.abs(this.changeUsd() - this.changeBreakdownTotalUsd()) < 0.01;
        },
        changeWarningMessage() {
          if (!this.activeOrder) return '';
          const diff = this.changeUsd() - this.changeBreakdownTotalUsd();
          if (Math.abs(diff) < 0.01) return 'Distribución de cambio correcta.';
          return `Faltan ${this.formatCurrency(diff, 'USD')} por distribuir.`;
        },

        changeMethodsValid() {
          if (!this.activeOrder) return true;
          if (this.activeOrder.changeOption === 'credit') return true;
          if (!this.hasChange()) return true;

          const needUsd = (+this.activeOrder.changeReturnUsd > 0) && !this.activeOrder.changeReturnUsdMethod;
          const needBs = (+this.activeOrder.changeReturnBs > 0) && !this.activeOrder.changeReturnBsMethod;

          return !(needUsd || needBs);
        },

        // SUBMIT
        canSubmit() {
          if (!this.activeOrder || this.activeOrder.items.length === 0) return false;
          if (this.activeOrder.isCredit) return !!this.activeOrder.dueDate;
          if (this.differenceUsd() > 0.01) return false;
          if (this.hasChange() && !this.changeBreakdownValid()) return false;
          if (!this.changeMethodsValid()) return false;
          return true;
        },
        submitButtonText() {
          if (!this.activeOrder || this.activeOrder.items.length === 0) return 'Agregue productos';

          if (!this.changeMethodsValid()) {
            return 'Selecciona método del vuelto';
          }

          if (this.activeOrder.isCredit) {
            return this.activeOrder.dueDate ? 'Guardar venta a crédito' : 'Falta fecha de vcto.';
          }
          if (this.differenceUsd() > 0.01) return 'Falta por pagar ' + this.formatCurrency(this.differenceUsd(), 'USD');
          if (this.hasChange() && !this.changeBreakdownValid()) return 'Corrija el cambio';
          return 'Finalizar Venta';
        },
        onBeforeSubmit(event) {
          if (!this.canSubmit()) {
            event.preventDefault();
            return;
          }
          if (this.activeOrder.isCredit) {
            const saldo = Math.max(0, this.differenceUsd());
            this.activeOrder.changeOption = 'credit';
            this.activeOrder.changeCreditUsd = saldo;
            this.activeOrder.changeCreditBs = this.eqUsdToBs(saldo);
            this.activeOrder.changeReturnUsd = 0;
            this.activeOrder.changeReturnBs = 0;
          }
          // Pequeña espera para asegurar que los inputs ocultos se actualicen antes del submit
          this.$nextTick(() => {
            event.target.submit();
          });
        },
      }));
    });

    document.addEventListener('DOMContentLoaded', () => {
      const ticketUrl = JSON.parse(String.raw`@json(session('ticket_url'))`);
      if (ticketUrl) {
        setTimeout(() => {
          window.open(ticketUrl, '_blank', 'noopener');
        }, 300);
      }
    });
  </script>
</x-app-layout>
