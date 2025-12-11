<x-app-layout>
  <x-slot name="header">
    <h2 class="text-xl font-semibold text-strong">Editar Usuario</h2>
  </x-slot>

  <div class="mx-auto max-w-3xl py-8 sm:px-6 lg:px-8">
    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="surface-card space-y-5">
      @csrf
      @method('PUT')
      @include('admin.users.partials.form', ['mode' => 'edit', 'user' => $user])
    </form>
  </div>
</x-app-layout>
