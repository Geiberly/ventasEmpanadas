<x-app-layout>
  <x-slot name="header">
    <h2 class="text-xl font-semibold text-strong">Nuevo Producto</h2>
  </x-slot>

  <div class="mx-auto max-w-3xl py-8 sm:px-6 lg:px-8">
    <form action="{{ route('admin.products.store') }}" method="POST" class="surface-card space-y-5">
      @csrf
      @include('admin.products.partials.form', ['mode' => 'create', 'product' => null, 'rate' => $rate])
    </form>
  </div>
</x-app-layout>
