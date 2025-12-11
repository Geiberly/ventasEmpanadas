ï»¿@php
  $u = $user ?? null;
  $roleSelected = old('role') ?? ($u ? $u->getRoleNames()->first() : null);
@endphp

<div>
  <label class="form-label">Nombre</label>
  <input
    name="name"
    value="{{ old('name', $u->name ?? '') }}"
    required
    maxlength="120"
    class="form-control mt-1"
  >
  @error('name')
    <p class="form-helper">{{ $message }}</p>
  @enderror
</div>

<div>
  <label class="form-label">Email</label>
  <input
    name="email"
    type="email"
    value="{{ old('email', $u->email ?? '') }}"
    required
    maxlength="150"
    class="form-control mt-1"
  >
  @error('email')
    <p class="form-helper">{{ $message }}</p>
  @enderror
</div>

<div class="grid grid-cols-1 gap-3 md:grid-cols-2">
  <div>
    <label class="form-label">Contraseña {{ ($mode ?? 'create') === 'edit' ? '(opcional)' : '' }}</label>
    <input
      name="password"
      type="password"
      {{ ($mode ?? 'create') === 'edit' ? '' : 'required' }}
      class="form-control mt-1"
    >
    @error('password')
      <p class="form-helper">{{ $message }}</p>
    @enderror
  </div>
  <div>
    <label class="form-label">Confirmar contraseña</label>
    <input
      name="password_confirmation"
      type="password"
      {{ ($mode ?? 'create') === 'edit' ? '' : 'required' }}
      class="form-control mt-1"
    >
  </div>
</div>

<div class="grid grid-cols-1 gap-3 md:grid-cols-2">
  <div>
    <label class="form-label">Rol</label>
    <select name="role" required class="form-control mt-1">
      <option value="" disabled {{ $roleSelected ? '' : 'selected' }}>Selecciona rol...</option>
      <option value="administrador" {{ $roleSelected === 'administrador' ? 'selected' : '' }}>Administrador</option>
      <option value="cajera" {{ $roleSelected === 'cajera' ? 'selected' : '' }}>Cajera</option>
    </select>
    @error('role')
      <p class="form-helper">{{ $message }}</p>
    @enderror
  </div>

  <div class="flex items-end">
    <label class="inline-flex items-center gap-2 mt-6">
      <input
        type="checkbox"
        name="active"
        value="1"
        {{ old('active', $u->active ?? true) ? 'checked' : '' }}
        class="form-checkbox"
      >
      <span class="text-sm text-subtle">Activo</span>
    </label>
  </div>
</div>

<div class="flex items-center justify-end gap-2 pt-2">
  <a href="{{ route('admin.users.index') }}" class="btn-ghost">Cancelar</a>
  <button type="submit" class="btn-primary">
    {{ ($mode ?? 'create') === 'edit' ? 'Actualizar' : 'Crear' }}
  </button>
</div>
