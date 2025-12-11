<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-strong">Reportes y Analíticas</h2>
    </x-slot>

    <div class="mx-auto max-w-7xl space-y-6 py-8 sm:px-6 lg:px-8">
        {{-- KPIs cortos --}}
        <div class="grid gap-4 md:grid-cols-3">
            <div class="surface-card p-4">
                <p class="text-xs font-semibold uppercase tracking-wide text-subtle">Hoy</p>
                <p class="text-3xl font-semibold text-strong mt-2">${{ number_format($today->usd ?? 0, 2) }}</p>
                <p class="text-xs text-subtle mt-1">{{ number_format($today->orders ?? 0) }} órdenes</p>
            </div>
            <div class="surface-card p-4">
                <p class="text-xs font-semibold uppercase tracking-wide text-subtle">Semana</p>
                <p class="text-3xl font-semibold text-strong mt-2">${{ number_format($week->usd ?? 0, 2) }}</p>
                <p class="text-xs text-subtle mt-1">{{ number_format($week->orders ?? 0) }} órdenes</p>
            </div>
            <div class="surface-card p-4">
                <p class="text-xs font-semibold uppercase tracking-wide text-subtle">Mes</p>
                <p class="text-3xl font-semibold text-strong mt-2">
                    ${{ number_format($month->usd ?? 0, 2) }} / {{ number_format($month->bs ?? 0, 2) }} Bs
                </p>
                <p class="text-xs text-subtle mt-1">Ref. tipo de cambio</p>
            </div>
        </div>

        {{-- Gráficas --}}
        <div class="grid gap-4 lg:grid-cols-2">

            {{-- NUEVO: Unidades por categoría (14 días) --}}
            <div class="surface-card p-4 lg:col-span-2">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-lg font-semibold text-strong">Unidades vendidas por categoría (14 días)</h3>
                    <span class="text-xs text-subtle">Barras apiladas</span>
                </div>
                <div class="relative h-72">
                    <canvas id="chartCatDaily" class="absolute inset-0 w-full h-full"></canvas>
                </div>
            </div>

            <div class="surface-card p-4">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-lg font-semibold text-strong">Ventas diarias (14 días)</h3>
                    <span class="text-xs text-subtle">USD vs Bs</span>
                </div>
                <div class="relative h-64 sm:h-72">
                    <canvas id="chartDaily" class="absolute inset-0 w-full h-full"></canvas>
                </div>
            </div>

            <div class="surface-card p-4">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-lg font-semibold text-strong">Ventas semanales</h3>
                    <span class="text-xs text-subtle">USD</span>
                </div>
                <div class="relative h-64 sm:h-72">
                    <canvas id="chartWeekly" class="absolute inset-0 w-full h-full"></canvas>
                </div>
            </div>

            <div class="surface-card p-4">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-lg font-semibold text-strong">Ventas mensuales (12 meses)</h3>
                    <span class="text-xs text-subtle">USD vs Bs</span>
                </div>
                <div class="relative h-64 sm:h-72">
                    <canvas id="chartMonthly" class="absolute inset-0 w-full h-full"></canvas>
                </div>
            </div>

            <div class="surface-card p-4">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-lg font-semibold text-strong">Top productos (unidades)</h3>
                    <span class="text-xs text-subtle">Top 5</span>
                </div>
                <div class="relative h-64 sm:h-72">
                    <canvas id="chartProducts" class="absolute inset-0 w-full h-full"></canvas>
                </div>
            </div>
        </div>

        {{-- Tablas --}}
        <div class="grid gap-4 lg:grid-cols-2">
            <div class="surface-card space-y-3 p-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-strong">Productos más vendidos</h3>
                    <span class="text-xs text-subtle">Top 5</span>
                </div>
                <table class="data-table">
                    <thead>
                    <tr>
                        <th>Producto</th>
                        <th class="text-right">Unidades</th>
                        <th class="text-right">USD</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($topProducts as $product)
                        <tr>
                            <td>{{ $product->product_name ?? 'Producto eliminado' }}</td>
                            <td class="text-right text-strong">{{ number_format($product->total_quantity ?? 0) }}</td>
                            <td class="text-right text-subtle">${{ number_format($product->total_usd ?? 0, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-3 text-center text-subtle">Aún no hay ventas registradas.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="surface-card space-y-3 p-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-strong">Productos con menor rotación</h3>
                    <span class="text-xs text-subtle">Últimas ventas</span>
                </div>
                <table class="data-table">
                    <thead>
                    <tr>
                        <th>Producto</th>
                        <th class="text-right">Unidades</th>
                        <th class="text-right">USD</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($topProducts->sortBy('total_quantity') as $product)
                        <tr>
                            <td>{{ $product->product_name ?? 'Producto eliminado' }}</td>
                            <td class="text-right text-strong">{{ number_format($product->total_quantity ?? 0) }}</td>
                            <td class="text-right text-subtle">${{ number_format($product->total_usd ?? 0, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-3 text-center text-subtle">Sin datos para mostrar.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- NUEVO: Tablas por categoría con desglose por día --}}
        @foreach(($totalsByCategory ?? []) as $cat => $totalCat)
            <div class="surface-card p-4 space-y-3">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-strong">{{ ucfirst($cat) }} — Total: {{ number_format($totalCat) }} und</h3>
                    <span class="text-xs text-subtle">Últimos 14 días</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="data-table">
                        <thead>
                        <tr>
                            <th>Producto</th>
                            @foreach(($catLabels ?? []) as $lbl)
                                <th class="text-right">{{ $lbl }}</th>
                            @endforeach
                            <th class="text-right">Total</th>
                        </tr>
                        </thead>
                        <tbody>
                        @php $rows = $grouped[$cat] ?? []; @endphp
                        @forelse($rows as $prod)
                            @php $sum = array_sum($prod['daily']); @endphp
                            <tr>
                                <td>{{ $prod['name'] }}</td>
                                @foreach($prod['daily'] as $q)
                                    <td class="text-right">{{ $q ?: '' }}</td>
                                @endforeach
                                <td class="text-right text-strong">{{ $sum }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ 2 + count($catLabels ?? []) }}" class="py-3 text-center text-subtle">Sin datos.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Datos para JS --}}
    <div id="chart-data"
         data-daily='@json($dailySales ?? [])'
         data-weekly='@json($weeklySales ?? [])'
         data-monthly='@json($monthlySales ?? [])'
         data-topprod='@json($topProductsChart ?? [])'
         data-cat-labels='@json($catLabels ?? [])'
         data-cat-datasets='@json($catDatasets ?? [])'>
    </div>

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        (function () {
            const root = getComputedStyle(document.documentElement);
            const clrAccent  = root.getPropertyValue('--accent-soft')?.trim()   || '#93c5fd';
            const clrAccent2 = root.getPropertyValue('--accent-strong')?.trim() || '#2563eb';
            const clrMuted   = root.getPropertyValue('--bg-muted')?.trim()      || '#e5e7eb';
            const clrText    = root.getPropertyValue('--text-strong')?.trim()   || '#111827';

            function barDataset(label, data, color) {
                return {
                    label,
                    data,
                    backgroundColor: color,
                    borderColor: color,
                    borderWidth: 0,
                    borderRadius: 6,
                    maxBarThickness: 26,
                    categoryPercentage: 0.7,
                    barPercentage: 0.8
                };
            }

            const commonOptions = {
                responsive: true,
                maintainAspectRatio: false,
                layout: { padding: 0 },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: clrText, maxRotation: 0, autoSkip: true, autoSkipPadding: 8 }
                    },
                    y: {
                        grid: { color: clrMuted },
                        ticks: { color: clrText, callback: v => '$' + v }
                    },
                },
                plugins: {
                    legend: { labels: { color: clrText, boxWidth: 16 } },
                    tooltip: {
                        callbacks: {
                            label: c => `${c.dataset.label}: $${Number((c.parsed.y ?? c.parsed.x ?? 0)).toLocaleString(undefined, {minimumFractionDigits:2, maximumFractionDigits:2})}`
                        }
                    }
                }
            };

            const dataEl   = document.getElementById('chart-data');
            const daily    = JSON.parse(dataEl.dataset.daily    || '[]');
            const weekly   = JSON.parse(dataEl.dataset.weekly   || '[]');
            const monthly  = JSON.parse(dataEl.dataset.monthly  || '[]');
            const topProd  = JSON.parse(dataEl.dataset.topprod  || '[]');
            const catLabels   = JSON.parse(dataEl.dataset.catLabels   || '[]');
            const catDatasets = JSON.parse(dataEl.dataset.catDatasets || '[]');

            // Ventas diarias
            const elDaily = document.getElementById('chartDaily');
            if (elDaily) {
                new Chart(elDaily, {
                    type: 'bar',
                    data: {
                        labels: daily.map(d => d.label),
                        datasets: [
                            barDataset('USD', daily.map(d => d.usd), clrAccent2),
                            barDataset('Bs (ref)', daily.map(d => d.bs), clrAccent)
                        ]
                    },
                    options: commonOptions
                });
            }

            // Ventas semanales
            const elWeekly = document.getElementById('chartWeekly');
            if (elWeekly) {
                new Chart(elWeekly, {
                    type: 'bar',
                    data: {
                        labels: weekly.map(w => w.label),
                        datasets: [barDataset('USD', weekly.map(w => w.total_usd ?? 0), clrAccent2)]
                    },
                    options: commonOptions
                });
            }

            // Ventas mensuales
            const elMonthly = document.getElementById('chartMonthly');
            if (elMonthly) {
                new Chart(elMonthly, {
                    type: 'bar',
                    data: {
                        labels: monthly.map(m => m.label),
                        datasets: [
                            barDataset('USD', monthly.map(m => m.usd), clrAccent2),
                            barDataset('Bs (ref)', monthly.map(m => m.bs), clrAccent)
                        ]
                    },
                    options: commonOptions
                });
            }

            // Top productos
            const elProducts = document.getElementById('chartProducts');
            if (elProducts) {
                new Chart(elProducts, {
                    type: 'bar',
                    data: {
                        labels: topProd.map(p => p.label),
                        datasets: [barDataset('Unidades', topProd.map(p => p.qty), clrAccent2)]
                    },
                    options: {
                        ...commonOptions,
                        indexAxis: 'y',
                        scales: {
                            x: { grid: { color: clrMuted }, ticks: { color: clrText } },
                            y: { grid: { display: false },     ticks: { color: clrText } }
                        },
                        plugins: {
                            ...commonOptions.plugins,
                            tooltip: { callbacks: { label: c => `${c.dataset.label}: ${c.parsed.x ?? 0} und` } }
                        }
                    }
                });
            }

            // NUEVO: Unidades por categoría (14 días) - barras apiladas
            const elCatDaily = document.getElementById('chartCatDaily');
            if (elCatDaily && catLabels.length && catDatasets.length) {
                const ds = catDatasets.map((d, i) => ({
                    label: d.label,
                    data: d.data,
                    borderWidth: 0,
                    borderRadius: 6,
                    maxBarThickness: 26,
                    categoryPercentage: 0.7,
                    barPercentage: 0.8,
                    backgroundColor: `hsl(${(i * 57) % 360} 70% 55% / 0.85)`,
                    borderColor: `hsl(${(i * 57) % 360} 70% 35%)`,
                }));

                new Chart(elCatDaily, {
                    type: 'bar',
                    data: { labels: catLabels, datasets: ds },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            x: { stacked: true, grid: { display: false } },
                            y: { stacked: true, grid: { color: clrMuted }, ticks: { precision: 0 } }
                        },
                        plugins: {
                            legend: { position: 'top' },
                            tooltip: { callbacks: { label: c => `${c.dataset.label}: ${c.parsed.y ?? 0} und` } }
                        }
                    }
                });
            }
        })();
    </script>
</x-app-layout>
