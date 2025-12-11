<x-app-layout>
  <x-slot name="header">
    <div class="flex justify-between items-end">
      <div>
        <h2 class="text-xl font-semibold text-strong">Ajustes de Costos</h2>
        <p class="text-sm text-subtle">Define los valores base para el cálculo del costo de producción y márgenes.</p>
      </div>
    </div>
  </x-slot>

  <div class="max-w-3xl mx-auto mt-6 bg-white dark:bg-gray-900 p-6 rounded-xl shadow-md">
    @if (session('ok'))
      <div class="mb-4 p-3 rounded-lg bg-emerald-100 text-emerald-800 font-medium">
        {{ session('ok') }}
      </div>
    @endif

    <form method="POST" action="{{ route('admin.settings.costs.update') }}" class="space-y-6">
      @csrf

      {{-- Merma global --}}
      <div>
        <label class="block font-medium text-gray-700 dark:text-gray-200">Merma global (%)</label>
        <input type="number" step="0.01" name="merma_global_pct" value="{{ old('merma_global_pct', $data['merma_global_pct']) }}"
               class="input w-full mt-1" min="0" max="100">
        <p class="text-sm text-gray-500">Porcentaje de pérdida promedio durante la producción.</p>
      </div>

      {{-- Tarifas / servicios --}}
      <div>
        <label class="block font-medium text-gray-700 dark:text-gray-200">Tarifas / Servicios (%)</label>
        <input type="number" step="0.01" name="tarifas_pct" value="{{ old('tarifas_pct', $data['tarifas_pct']) }}"
               class="input w-full mt-1" min="0" max="100">
        <p class="text-sm text-gray-500">Porcentaje adicional por servicios, impuestos o comisiones.</p>
      </div>

      {{-- Empaque --}}
      <div>
        <label class="block font-medium text-gray-700 dark:text-gray-200">Costo unitario de empaque (USD)</label>
        <input type="number" step="0.0001" name="empaque_unitario_usd" value="{{ old('empaque_unitario_usd', $data['empaque_unitario_usd']) }}"
               class="input w-full mt-1" min="0">
      </div>

      {{-- Mano de obra --}}
      <div>
        <label class="block font-medium text-gray-700 dark:text-gray-200">Costo unitario de mano de obra (USD)</label>
        <input type="number" step="0.0001" name="mano_obra_unitaria_usd" value="{{ old('mano_obra_unitaria_usd', $data['mano_obra_unitaria_usd']) }}"
               class="input w-full mt-1" min="0">
      </div>

      {{-- Energía --}}
      <div>
        <label class="block font-medium text-gray-700 dark:text-gray-200">Costo unitario de energía (USD)</label>
        <input type="number" step="0.0001" name="energia_unitaria_usd" value="{{ old('energia_unitaria_usd', $data['energia_unitaria_usd']) }}"
               class="input w-full mt-1" min="0">
      </div>

      <div class="flex justify-end">
        <x-primary-button>Guardar cambios</x-primary-button>
      </div>
    </form>
  </div>
</x-app-layout>

