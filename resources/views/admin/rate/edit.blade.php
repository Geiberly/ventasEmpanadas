<x-app-layout>
  <x-slot name="header">
    <h2 class="text-xl font-semibold text-strong">Tasa USD - Bs</h2>
  </x-slot>

  <div class="mx-auto max-w-md py-8 sm:px-6 lg:px-8">
    @if(session('ok'))
      <div class="alert alert-success">
        {{ session('ok') }}
      </div>
    @endif

    <form action="{{ route('admin.rate.update') }}" method="POST" class="surface-card space-y-5">
      @csrf
      @method('PUT')

      <div>
        <label class="form-label">Tasa (Bs por $1)</label>
        <input
          name="rate"
          type="number"
          step="0.0001"
          min="0.0001"
          value="{{ old('rate', number_format($rate, 4, '.', '')) }}"
          required
          class="form-control mt-1"
        >
        @error('rate')
          <p class="form-helper">{{ $message }}</p>
        @enderror
      </div>

      <div class="flex items-center justify-end gap-2 pt-2">
        <a href="{{ route('admin.products.index') }}" class="btn-ghost">Cancelar</a>
        <button class="btn-primary">Guardar</button>
      </div>
    </form>
  </div>
</x-app-layout>
