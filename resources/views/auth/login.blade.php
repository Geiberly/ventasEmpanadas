<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', "Lupe's Lunch") }}</title>

    <script>
      (function() {
        const stored = localStorage.getItem('theme');
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        const shouldUseDark = stored ? stored === 'dark' : prefersDark;
        if (shouldUseDark) {
          document.documentElement.classList.add('dark');
        } else {
          document.documentElement.classList.remove('dark');
        }
      })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
  </head>
  <body class="auth-body">
    <div
      x-data="{
        theme: localStorage.getItem('theme') ?? (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'),
        toggleTheme() {
          this.theme = this.theme === 'dark' ? 'light' : 'dark';
          localStorage.setItem('theme', this.theme);
          document.documentElement.classList.toggle('dark', this.theme === 'dark');
        }
      }"
      class="auth-wrapper"
    >
      <section class="auth-hero hidden lg:flex">
        <div class="auth-badge">
          <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" stroke-width="1.6" stroke="currentColor">
            <path d="M4 10l3.5 3.5L16 5" stroke-linecap="round" stroke-linejoin="round" />
          </svg>
          Control total
        </div>

        <div>
          <h1>Gestiona ventas, cajas y créditos desde un solo panel.</h1>
          <p>Monitorea el desempeño diario de Lupe's Lunch, controla tus cajas y ofrece seguimiento rápido a tus clientes.</p>
        </div>

        <div class="auth-footer">
          <div class="auth-brand">
            <span class="logo">
              <img src="{{ asset('images/lupes-logo.png') }}" alt="Lupe's Lunch" class="h-8 w-8 rounded-lg object-cover">
            </span>
            <span>Lupe's Lunch</span>
          </div>
          <div class="progress">
            <svg class="h-3 w-3" viewBox="0 0 12 12" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
              <circle cx="2" cy="6" r="2" opacity="0.4" />
              <circle cx="6" cy="6" r="2" />
              <circle cx="10" cy="6" r="2" opacity="0.4" />
            </svg>
            Conectando al panel seguro
          </div>
        </div>
      </section>

      <section class="auth-card">
        <div class="flex items-start justify-between">
          <div>
            <h2 class="text-strong text-2xl font-semibold tracking-tight">Inicia sesión</h2>
            <p class="text-subtle text-sm mt-1">Accede con tus credenciales para administrar las ventas.</p>
          </div>
          <button
            type="button"
            class="icon-button theme-toggle"
            :class="{ 'is-dark': theme === 'dark' }"
            @click="toggleTheme()"
            :aria-label="theme === 'dark' ? 'Cambiar a modo claro' : 'Cambiar a modo oscuro'"
          >
            <svg x-cloak x-show="theme === 'dark'" class="h-5 w-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke-width="1.8" stroke="currentColor">
              <path d="M12 6.75c.69 0 1.25-.56 1.25-1.25V3.5c0-.69-.56-1.25-1.25-1.25s-1.25.56-1.25 1.25V5.5c0 .69.56 1.25 1.25 1.25zM12 21.75c.69 0 1.25-.56 1.25-1.25v-1.75c0-.69-.56-1.25-1.25-1.25s-1.25.56-1.25 1.25v1.75c0 .69.56 1.25 1.25 1.25zM5.47 8.22a1.25 1.25 0 001.77-1.77L6 5.21a1.25 1.25 0 00-1.77 1.77l1.24 1.24zM18.53 17.28a1.25 1.25 0 001.77-1.77l-1.24-1.24a1.25 1.25 0 00-1.77 1.77l1.24 1.24zM3.5 12c0-.69-.56-1.25-1.25-1.25H.5C-.19 10.75-.75 11.31-.75 12s.56 1.25 1.25 1.25h1.75C2.94 13.25 3.5 12.69 3.5 12zM23.5 10.75h-1.75c-.69 0-1.25.56-1.25 1.25s.56 1.25 1.25 1.25h1.75c.69 0 1.25-.56 1.25-1.25s-.56-1.25-1.25-1.25zM5.47 17.28l-1.24 1.24a1.25 1.25 0 101.77 1.77l1.24-1.24a1.25 1.25 0 10-1.77-1.77zM18.53 6.72l1.24-1.24a1.25 1.25 0 10-1.77-1.77l-1.24 1.24a1.25 1.25 0 001.77 1.77zM12 7.75a4.25 4.25 0 100 8.5 4.25 4.25 0 000-8.5z" />
            </svg>
            <svg x-cloak x-show="theme === 'light'" class="h-5 w-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke-width="1.8" stroke="currentColor">
              <path d="M21 12.79A9 9 0 1111.21 3a6.75 6.75 0 109.79 9.79z" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
          </button>
        </div>

        <x-auth-session-status class="alert-success rounded-xl px-4 py-3 text-sm" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
          @csrf

          <div class="space-y-2">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block w-full rounded-xl border px-4 py-2.5 text-sm" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-1 text-sm text-rose-500" />
          </div>

          <div class="space-y-2">
            <div class="flex items-center justify-between">
              <x-input-label for="password" :value="__('Password')" />
              @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-sm text-indigo-500 hover:text-indigo-400">¿Olvidaste tu contraseña?</a>
              @endif
            </div>
            <x-text-input id="password" class="block w-full rounded-xl border px-4 py-2.5 text-sm" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-1 text-sm text-rose-500" />
          </div>

          <label class="flex items-center gap-2 text-sm text-subtle" for="remember_me">
            <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
            <span>Recordarme en este dispositivo</span>
          </label>

          <button class="btn-primary w-full justify-center">Entrar al panel</button>
        </form>

        <p class="text-center text-xs text-subtle">Lupe's Lunch © {{ now()->year }}. Plataforma privada.</p>
      </section>
    </div>
  </body>
</html>
