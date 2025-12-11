<x-app-layout>
  <x-slot name="header">
    <div class="flex flex-wrap items-center justify-between gap-3">
      <h2 class="text-xl font-semibold text-strong">Gestión de Usuarios</h2>
      <a href="{{ route('admin.users.create') }}" class="btn-primary">Nuevo</a>
    </div>
  </x-slot>

  <div class="mx-auto max-w-7xl space-y-6 py-8 sm:px-6 lg:px-8">
    @if(session('ok'))
      <div class="alert alert-success">
        {{ session('ok') }}
      </div>
    @endif

    <form method="GET" class="surface-card flex flex-col gap-3 md:flex-row md:items-center">
      <input
        name="q"
        value="{{ request('q') }}"
        placeholder="Buscar por nombre o email"
        class="form-control md:flex-1"
      >
      <button type="submit" class="btn-ghost md:w-auto">Buscar</button>
    </form>

    <div class="surface-card surface-card--flush">
      <div class="data-table-wrapper">
        <table class="data-table">
          <thead>
            <tr>
              <th>Nombre</th>
              <th>Email</th>
              <th>Rol</th>
              <th>Estado</th>
              <th class="text-right">Acciones</th>
            </tr>
          </thead>
          <tbody>
            @forelse($users as $u)
              @php
                $role = $u->getRoleNames()->first();
                $roleBadge = $role === 'administrador' ? 'badge-info' : ($role ? 'badge-warning' : '');
              @endphp
              <tr>
                <td class="font-semibold text-strong">{{ $u->name }}</td>
                <td>{{ $u->email }}</td>
                <td class="text-center">
                  <span class="badge {{ $roleBadge }}">{{ $role ?? 'N/D' }}</span>
                </td>
                <td class="text-center">
                  <span class="badge {{ $u->active ? 'badge-success' : 'badge-danger' }}">{{ $u->active ? 'Activo' : 'Inactivo' }}</span>
                </td>
                <td class="text-right">
                  <div class="inline-flex items-center gap-3">
                    <a class="link-accent" href="{{ route('admin.users.edit', $u) }}">Editar</a>
                    <form
                      class="inline"
                      method="POST"
                      action="{{ route('admin.users.toggle', $u) }}"
                      onsubmit="return confirm('¿Cambiar estado del usuario?');"
                    >
                      @csrf
                      @method('PATCH')
                      <button type="submit" class="link-muted">
                        {{ $u->active ? 'Desactivar' : 'Activar' }}
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td class="py-6 text-center text-subtle" colspan="5">Sin resultados</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div class="table-footer">
        {{ $users->links() }}
      </div>
    </div>
  </div>
</x-app-layout>

