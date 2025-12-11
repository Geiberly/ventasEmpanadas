<x-app-layout>
  <x-slot name="header">
    <h2 class="text-xl font-semibold text-strong">Editar Producto</h2>
  </x-slot>

  <div class="mx-auto max-w-3xl py-8 sm:px-6 lg:px-8">
    <form action="{{ route('admin.products.update', $product) }}" method="POST" class="surface-card space-y-5">
      @csrf
      @method('PUT')
      @include('admin.products.partials.form', ['mode' => 'edit', 'product' => $product, 'rate' => $rate])
    </form>
  </div>
</x-app-layout>
