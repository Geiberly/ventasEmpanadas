<x-app-layout>
    <x-slot name="header">
        {{-- TÍTULO RESTAURADO: Para eliminar la barra blanca vacía y restaurar la separación --}}
        <div>
            <h2 class="text-2xl font-bold text-strong tracking-tight">Panel de Administración</h2>
            <p class="text-sm text-subtle mt-1">Un resumen de la actividad y rendimiento de tu negocio.</p>
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl space-y-8 py-8 sm:px-6 lg:px-8">

        {{-- ELIMINADO: El título principal ya no está aquí, volvió al header --}}

        {{-- ==== Cálculos (Sin cambios) ==== --}}
        @php
        $usdToday = (float)($salesToday->usd ?? 0);
        $usdWeek = (float)($salesWeek->usd ?? 0);
        $usdMonth = (float)($salesMonth->usd ?? 0);
        $maxCardUsd = max(1, $usdToday, $usdWeek, $usdMonth);
        $pToday = min(100, max(0, ($usdToday / $maxCardUsd) * 100));
        $pWeek = min(100, max(0, ($usdWeek / $maxCardUsd) * 100));
        $pMonth = min(100, max(0, ($usdMonth / $maxCardUsd) * 100));
        $bsMonth = (float)($salesMonth->bs ?? 0);
        $pBs = $usdMonth > 0 ? min(100, max(0, ($bsMonth / max(1, $usdMonth)) * 100)) : 0;
        @endphp

        {{-- ==== 1. Resumen de Ventas (KPIs) ==== --}}
        <div class="space-y-5">
            <h3 class="text-lg font-semibold text-strong tracking-tight">Resumen de Ventas</h3>
            <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
                {{-- Ventas hoy --}}
                <div class="surface-card p-5 transition-all duration-300 hover:shadow-lg">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-semibold uppercase tracking-wide text-subtle">Ventas hoy</p>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-subtle" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <p class="text-3xl font-bold text-strong mt-2">${{ number_format($usdToday, 2) }}</p>
                    <p class="text-xs text-subtle mt-1">{{ number_format($salesToday->orders ?? 0) }} órdenes</p>
                    <div class="mt-3 h-2.5 rounded-full bg-[var(--bg-muted)]" aria-hidden="true">
                        <div class="h-2.5 rounded-full bg-[var(--accent-soft)] [width:var(--w)]"
                             style="--w: {{ number_format($pToday, 2, '.', '') }}%;"></div>
                    </div>
                </div>

                {{-- Ventas semana actual --}}
                <div class="surface-card p-5 transition-all duration-300 hover:shadow-lg">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-semibold uppercase tracking-wide text-subtle">Ventas semana actual</p>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-subtle" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <p class="text-3xl font-bold text-strong mt-2">${{ number_format($usdWeek, 2) }}</p>
                    <p class="text-xs text-subtle mt-1">{{ number_format($salesWeek->orders ?? 0) }} órdenes</p>
                    <div class="mt-3 h-2.5 rounded-full bg-[var(--bg-muted)]" aria-hidden="true">
                        <div class="h-2.5 rounded-full bg-[var(--accent-soft)] [width:var(--w)]"
                             style="--w: {{ number_format($pWeek, 2, '.', '') }}%;"></div>
                    </div>
                </div>

                {{-- Ventas mes actual --}}
                <div class="surface-card p-5 transition-all duration-300 hover:shadow-lg">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-semibold uppercase tracking-wide text-subtle">Ventas mes actual</p>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-subtle" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                        </svg>
                    </div>
                    <p class="text-3xl font-bold text-strong mt-2">${{ number_format($usdMonth, 2) }}</p>
                    <p class="text-xs text-subtle mt-1">{{ number_format($salesMonth->orders ?? 0) }} órdenes</p>
                    <div class="mt-3 h-2.5 rounded-full bg-[var(--bg-muted)]" aria-hidden="true">
                        <div class="h-2.5 rounded-full bg-[var(--accent-soft)] [width:var(--w)]"
                             style="--w: {{ number_format($pMonth, 2, '.', '') }}%;"></div>
                    </div>
                </div>

                {{-- Ventas en bolívares (mes) --}}
                <div class="surface-card p-5 transition-all duration-300 hover:shadow-lg">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-semibold uppercase tracking-wide text-subtle">Ventas en Bolívares (mes)</p>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-subtle" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0c-1.657 0-3-.895-3-2s1.343-2 3-2 3-.895 3-2 1.343-2 3-2m0 8c1.11 0 2.08-.402 2.599-1M12 16v1m0-1v-8" />
                        </svg>
                    </div>
                    <p class="text-3xl font-bold text-strong mt-2">{{ number_format($salesMonth->bs ?? 0, 2) }} Bs</p>
                    <p class="text-xs text-subtle mt-1">Referencia al tipo de cambio actual</p>
                    <div class="mt-3 h-2.5 rounded-full bg-[var(--bg-muted)]" aria-hidden="true">
                        <div class="h-2.5 rounded-full bg-[var(--accent-soft)] [width:var(--w)]"
                             style="--w: {{ number_format($pBs, 2, '.', '') }}%;"></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ==== 2. Gestión de Costos y Rentabilidad (Sección Unificada) ==== --}}
        <div class="space-y-5">
            <h3 class="text-lg font-semibold text-strong tracking-tight">Gestión de Costos y Rentabilidad</h3>
            
            {{-- Sub-sección: Resumen de Resultados --}}
            <div class="grid gap-5 md:grid-cols-2">
                {{-- Tarjeta Compuesta: HOY --}}
                <div class="surface-card p-5 space-y-3">
                    <p class="text-base font-semibold text-strong">Resultados de Hoy</p>
                    <div class="flex items-baseline justify-between">
                        <p class="text-xs font-semibold uppercase tracking-wide text-subtle">Utilidad Bruta</p>
                        <p class="text-2xl font-semibold text-strong">${{ number_format($grossTodayUsd ?? 0, 2) }}</p>
                    </div>
                    <div class="flex items-baseline justify-between">
                        <p class="text-xs text-subtle">Margen</p>
                        <p class="text-sm font-medium text-strong">{{ number_format($marginTodayPct ?? 0, 2) }}%</p>
                    </div>
                    <div class="flex items-baseline justify-between border-t border-[var(--bg-muted)] pt-3 mt-2">
                        <p class="text-xs text-subtle">COGS (Costo)</p>
                        <p class="text-sm font-medium text-subtle">${{ number_format($cogsTodayUsd ?? 0, 2) }}</p>
                    </div>
                </div>
                
                {{-- Tarjeta Compuesta: SEMANA --}}
                <div class="surface-card p-5 space-y-3">
                    <p class="text-base font-semibold text-strong">Resultados de la Semana</p>
                    <div class="flex items-baseline justify-between">
                        <p class="text-xs font-semibold uppercase tracking-wide text-subtle">Utilidad Bruta</p>
                        <p class="text-2xl font-semibold text-strong">${{ number_format($grossWeekUsd ?? 0, 2) }}</p>
                    </div>
                    <div class="flex items-baseline justify-between">
                        <p class="text-xs text-subtle">Margen</p>
                        <p class="text-sm font-medium text-strong">{{ number_format($marginWeekPct ?? 0, 2) }}%</p>
                    </div>
                    <div class="flex items-baseline justify-between border-t border-[var(--bg-muted)] pt-3 mt-2">
                        <p class="text-xs text-subtle">COGS (Costo)</p>
                        <p class="text-sm font-medium text-subtle">${{ number_format($cogsWeekUsd ?? 0, 2) }}</p>
                    </div>
                </div>
            </div>

            {{-- Sub-sección: Accesos Rápidos de Costeo --}}
            <div class="grid gap-5 sm:grid-cols-3">
                <a href="{{ route('admin.ingredients.index') }}" class="group surface-card p-5 text-center transition-all duration-300 hover:shadow-md">
                    {{-- Icono: CORREGIDO --}}
                    <div class="flex justify-center mb-3">
                        <div class="bg-[var(--bg-muted)] p-3 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-[var(--accent-strong)]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                    </div>
                    <p class="text-base font-semibold text-strong">Ingredientes</p>
                    <p class="text-xs text-subtle mt-1">Gestiona costos y unidades.</p>
                </a>

                <a href="{{ route('admin.recipes.index') }}" class="group surface-card p-5 text-center transition-all duration-300 hover:shadow-md">
                    {{-- Icono: CORREGIDO --}}
                    <div class="flex justify-center mb-3">
                        <div class="bg-[var(--bg-muted)] p-3 rounded-lg">
                             <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-[var(--accent-strong)]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v11.5M4 6.253h16M4 17.747h16M7.404 3.243l4.596 4.596m0 0l4.596-4.596M12 7.839l4.596 4.596m-4.596-4.596L7.404 12.435" />
                            </svg>
                        </div>
                    </div>
                    <p class="text-base font-semibold text-strong">Recetas por producto</p>
                    <p class="text-xs text-subtle mt-1">Define la composición de productos.</p>
                </a>

                <a href="{{ route('admin.profits.index') }}" class="group surface-card p-5 text-center transition-all duration-300 hover:shadow-md">
                    {{-- Icono: CORREGIDO --}}
                    <div class="flex justify-center mb-3">
                        <div class="bg-[var(--bg-muted)] p-3 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-[var(--accent-strong)]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 0v6m0-6h-6m-6 4h18M5 11h14M5 15h14M4 7h16a1 1 0 011 1v10a1 1 0 01-1 1H4a1 1 0 01-1-1V8a1 1 0 011-1z" />
                            </svg>
                        </div>
                    </div>
                    <p class="text-base font-semibold text-strong">Calculadora de Ganancias</p>
                    <p class="text-xs text-subtle mt-1">Analiza precios, COGS y margen.</p>
                </a>
            </div>
        </div>

        {{-- ==== 3. Análisis Detallado ==== --}}
        <div class="space-y-5">
            <h3 class="text-lg font-semibold text-strong tracking-tight">Análisis Detallado</h3>
            
            {{-- Tendencia semanal --}}
            <div class="surface-card p-5">
                <div class="flex items-center justify-between border-b border-[var(--bg-muted)] pb-3">
                    <h3 class="text-base font-semibold text-strong">Tendencia semanal</h3>
                    <span class="text-xs font-medium text-subtle">Últimas {{ $weeklySales->count() }} semanas</span>
                </div>
                @if($weeklySales->isEmpty())
                <p class="text-subtle text-sm text-center py-6">Aún no hay datos suficientes para mostrar la tendencia.</p>
                @else
                <div class="space-y-4 pt-4">
                    @foreach($weeklySales as $week)
                    @php
                    $progress = $maxWeeklyUsd > 0 ? ($week['total_usd'] / $maxWeeklyUsd) * 100 : 0;
                    $progress = max(0, min(100, (float) $progress));
                    @endphp
                    <div class="space-y-1.5">
                        <div class="flex items-baseline justify-between text-sm">
                            <p class="text-strong font-medium">{{ $week['label'] }}</p>
                            <span class="text-subtle text-xs">
                                <span class="text-strong font-semibold text-sm">${{ number_format($week['total_usd'], 2) }}</span> • {{ $week['orders'] }} órdenes
                            </span>
                        </div>
                        <div class="h-2.5 rounded-full bg-[var(--bg-muted)]" aria-hidden="true">
                            <div class="h-2.5 rounded-full bg-[var(--accent-soft)] [width:var(--w)]"
                                 style="--w: {{ number_format($progress, 2, '.', '') }}%;"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

            {{-- Agrupador de Tablas de productos --}}
            <div class="surface-card">
                <div class="grid lg:grid-cols-2">
                    {{-- Tabla 1: Más Vendidos --}}
                    <div class="p-5">
                        <div class="flex items-center justify-between border-b border-[var(--bg-muted)] pb-3">
                            <h3 class="text-base font-semibold text-strong">Productos más vendidos</h3>
                            <span class="text-xs font-medium text-subtle">Top 5</span>
                        </div>
                        <table class="data-table w-full mt-3">
                            <thead>
                                <tr class="border-b border-[var(--bg-muted)]">
                                    <th class="text-left text-xs font-semibold uppercase text-subtle p-3">Producto</th>
                                    <th class="text-right text-xs font-semibold uppercase text-subtle p-3">Unidades</th>
                                    <th class="text-right text-xs font-semibold uppercase text-subtle p-3">USD</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[var(--bg-muted)]">
                                @forelse($topProducts as $product)
                                <tr class="transition-colors duration-200 hover:bg-[var(--bg-muted)]">
                                    <td class="p-3 text-sm font-medium text-strong">{{ $product->product_name ?? 'Producto eliminado' }}</td>
                                    <td class="p-3 text-right text-sm text-strong">{{ number_format($product->total_quantity ?? 0) }}</td>
                                    <td class="p-3 text-right text-sm text-subtle">${{ number_format($product->total_usd ?? 0, 2) }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="py-6 text-center text-subtle text-sm">Aún no hay ventas registradas.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    {{-- Tabla 2: Menor Rotación --}}
                    <div class="p-5 lg:border-l lg:border-[var(--bg-muted)]">
                        <div class="flex items-center justify-between border-b border-[var(--bg-muted)] pb-3">
                            <h3 class="text-base font-semibold text-strong">Productos con menor rotación</h3>
                            <span class="text-xs font-medium text-subtle">Últimas ventas</span>
                        </div>
                        <table class="data-table w-full mt-3">
                            <thead>
                                <tr class="border-b border-[var(--bg-muted)]">
                                    <th class="text-left text-xs font-semibold uppercase text-subtle p-3">Producto</th>
                                    <th class="text-right text-xs font-semibold uppercase text-subtle p-3">Unidades</th>
                                    <th class="text-right text-xs font-semibold uppercase text-subtle p-3">USD</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[var(--bg-muted)]">
                                @forelse($lowProducts as $product)
                                <tr class="transition-colors duration-200 hover:bg-[var(--bg-muted)]">
                                    <td class="p-3 text-sm font-medium text-strong">{{ $product->product_name ?? 'Producto eliminado' }}</td>
                                    <td class="p-3 text-right text-sm text-strong">{{ number_format($product->total_quantity ?? 0) }}</td>
                                    <td class="p-3 text-right text-sm text-subtle">${{ number_format($product->total_usd ?? 0, 2) }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="py-6 text-center text-subtle text-sm">Sin datos para mostrar.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        {{-- Sección deshabilitada (Oculta, sin cambios) --}}
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 hidden">
            <p class="text-xs font-semibold uppercase tracking-wide text-subtle">Facturar</p>
            <p class="text-lg font-semibold text-strong mt-2">Nueva venta</p>
            <p class="text-xs text-subtle mt-1">Facturación ágil, pagos combinados y WhatsApp para créditos.</p>
        </div>

    </div>
</x-app-layout>

