<x-app-layout>
  @php @endphp
  <x-slot name="header">
    <div class="flex items-center justify-between">
      <h2 class="font-semibold text-xl">Panel de Caja</h2>
      <a href="{{ route('cajera.orders.create') }}" class="rounded-xl bg-indigo-600 px-3 py-2 text-sm font-medium text-white shadow hover:bg-indigo-700">Nueva venta</a>
    </div>
  </x-slot>

  <div class="py-8 max-w-4xl mx-auto space-y-6 sm:px-6 lg:px-8">
    <div class="rounded-xl bg-white p-6 shadow">
      <p class="text-gray-700">Hola, {{ auth()->user()->name }}. Registra las ventas desde el botón “Nueva venta”.</p>

      <div class="mt-6 space-y-4 text-sm text-gray-600">
        @if ($openSession)
          <div class="flex items-center justify-between rounded-xl border border-indigo-100 bg-indigo-50 px-4 py-3 text-indigo-700">
            <div>
              <p class="font-semibold">Caja abierta</p>
              <p class="text-xs text-indigo-500">Desde {{ $openSession->opened_at?->format('d/m/Y H:i') ?? 'N/D' }}</p>
            </div>
            <div class="text-xs text-indigo-600">Pendiente por cierre del administrador</div>
          </div>
        @else
          <div class="rounded-xl border border-emerald-100 bg-emerald-50 px-4 py-3 text-emerald-700">
            <p class="font-semibold">No tienes una caja abierta.</p>
            <p class="text-xs text-emerald-600">Se abrirá automáticamente cuando registres la próxima venta.</p>
          </div>
        @endif

        @if ($lastClosed)
          <div class="rounded-xl border border-gray-200 px-4 py-3">
            <p class="font-semibold text-gray-700">Último cierre realizado</p>
            <p class="text-xs text-gray-500">{{ $lastClosed->closed_at?->format('d/m/Y H:i') ?? 'N/D' }} por {{ $lastClosed->closer?->name ?? 'Administrador' }}</p>
            <p class="mt-1 text-xs text-gray-400">Consulta con tu administrador para detalles de totales.</p>
          </div>
        @endif
      </div>
    </div>

    <div class="rounded-xl border border-dashed border-gray-300 p-6 text-center text-sm text-gray-500">
      Solo puedes registrar nuevas ventas. Para reportes y totales, contacta a un administrador.
    </div>
  </div>
</x-app-layout>
