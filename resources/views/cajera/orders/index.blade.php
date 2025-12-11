<x-app-layout>
  @php
    $orderShowRoute = 'cajera.orders.show';
  @endphp
  <x-slot name="header">
    <div class="flex items-center justify-between">
      <h2 class="font-semibold text-xl">Historial de ventas</h2>
      <a href="{{ route('cajera.orders.create') }}" class="rounded-xl bg-indigo-600 px-3 py-2 text-sm font-medium text-white shadow hover:bg-indigo-700">Nueva venta</a>
    </div>
  </x-slot>

  <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="mb-4 rounded-xl bg-white p-4 shadow">
      <form method="GET" class="flex flex-col gap-3 sm:flex-row sm:items-end">
        <div>
          <label class="block text-sm font-medium text-gray-700">Fecha</label>
          <input type="date" name="date" value="{{ $selectedDate }}"
                 class="mt-1 rounded-xl border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>
        <div>
          <button class="rounded-xl border border-gray-300 px-3 py-2 text-sm font-medium hover:bg-gray-50">Filtrar</button>
        </div>
      </form>
    </div>

    <div class="overflow-hidden rounded-xl border bg-white shadow">
      <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-600">
          <tr>
            <th class="px-4 py-2 text-left">Factura</th>
            <th class="px-4 py-2 text-left">Fecha</th>
            <th class="px-4 py-2 text-left">Cliente</th>
            <th class="px-4 py-2 text-right">Total USD</th>
            <th class="px-4 py-2 text-right">Total Bs</th>
            <th class="px-4 py-2 text-left">Pagos</th>
            <th class="px-4 py-2"></th>
          </tr>
        </thead>
        <tbody>
          @forelse ($orders as $order)
            <tr class="border-t">
              <td class="px-4 py-2 font-semibold text-gray-700">{{ $order->number }}</td>
              <td class="px-4 py-2 text-gray-600">{{ $order->created_at->format('d/m/Y H:i') }}</td>
              <td class="px-4 py-2 text-gray-700">{{ $order->customer_name ?? 'Consumidor final' }}</td>
              <td class="px-4 py-2 text-right">${{ number_format($order->total_usd, 2) }}</td>
              <td class="px-4 py-2 text-right">{{ number_format($order->total_bs, 2) }} Bs</td>
              <td class="px-4 py-2 text-gray-600">
                @foreach ($order->payments as $payment)
                  <div>{{ $payment->method_label }}: {{ $payment->currency === 'USD' ? '$' . number_format($payment->amount_usd, 2) : number_format($payment->amount_bs, 2) . ' Bs' }}</div>
                @endforeach
              </td>
              <td class="px-4 py-2 text-right">
                <a href="{{ route($orderShowRoute, $order) }}" class="text-indigo-600 hover:underline">Ver</a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="px-4 py-6 text-center text-gray-500">No hay facturas registradas para esta fecha.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
      <div class="px-4 py-3">{{ $orders->links() }}</div>
    </div>
  </div>
</x-app-layout>
