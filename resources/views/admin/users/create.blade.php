<x-app-layout>
  <x-slot name="header">
    <h2 class="text-xl font-semibold text-strong">Nuevo Usuario</h2>
  </x-slot>

  <div class="mx-auto max-w-3xl py-8 sm:px-6 lg:px-8">
    <form method="POST" action="{{ route('admin.users.store') }}" class="surface-card space-y-5">
      @csrf
      @include('admin.users.partials.form', ['mode' => 'create'])
    </form>
  </div>
</x-app-layout>
