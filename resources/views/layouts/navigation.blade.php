<nav
  x-data="{
    open: false,
    theme: localStorage.getItem('theme') ?? (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'),
    init() {
      this.applyTheme();
      this.$watch('theme', (value) => {
        localStorage.setItem('theme', value);
        this.applyTheme();
      });
    },
    applyTheme() {
      document.documentElement.classList.toggle('dark', this.theme === 'dark');
    },
    toggleTheme() {
      this.theme = this.theme === 'dark' ? 'light' : 'dark';
    }
  }"
  @keydown.escape.window="open = false"
  class="relative"
>
  @php
    // Activo solo para rutas de cajera
    $isOrderActive = request()->routeIs('cajera.orders.create')
      || request()->routeIs('cajera.orders.show');
    // Contexto del prefijo de ruta
    $inAdmin = request()->routeIs('admin.*');
    $inCajera = request()->routeIs('cajera.*');
    // Logout por guard
    $logoutRoute = $inAdmin ? 'admin.logout' : ($inCajera ? 'cajera.logout' : (auth('admin')->check() ? 'admin.logout' : (auth('cajera')->check() ? 'cajera.logout' : 'logout')));
  @endphp
  <div class="glass-nav flex items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">
    <div class="flex items-center gap-3 lg:gap-6">
      <button
        class="icon-button lg:hidden"
        @click="open = true"
        aria-label="Abrir menu"
      >
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
          <path d="M4 6.75h16M4 12h16m-16 5.25h16" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
      </button>

      <div class="flex items-center gap-3">
        <span class="nav-logo">
          <img src="{{ asset('images/lupes-logo.png') }}" alt="Lupe's Lunch" class="h-9 w-9 rounded-2xl object-cover">
        </span>
        <div class="flex flex-col">
          <span class="text-strong text-sm font-semibold">Lupe's Lunch</span>
          <span class="text-subtle text-xs uppercase tracking-[0.18em]">Panel de gestion</span>
        </div>
      </div>

      <div class="nav-inline">
        <a href="{{ route($inAdmin ? 'admin.dashboard' : ($inCajera ? 'cajera.dashboard' : 'dashboard')) }}" class="nav-chip {{ request()->routeIs('dashboard') ? 'nav-chip-active' : '' }}">
          <span class="nav-chip-icon">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke-width="1.6" stroke="currentColor">
              <path d="M3 10.5L12 3l9 7.5" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M5.25 9.75V20.5A1.5 1.5 0 006.75 22h3.5v-5.5a.75.75 0 01.75-.75h2a.75.75 0 01.75.75V22h3.5a1.5 1.5 0 001.5-1.5V9.75" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
          </span>
          <span>Inicio</span>
        </a>

        @if($inAdmin)
        @role('administrador')
          <a href="{{ route('admin.products.index') }}" class="nav-chip {{ request()->routeIs('admin.products.*') ? 'nav-chip-active' : '' }}">
            <span class="nav-chip-icon">
              <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke-width="1.6" stroke="currentColor">
                <path d="M8.25 7.5V6a3.75 3.75 0 017.5 0v1.5" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M5.25 7.5h13.5l-.9 11.1a2.25 2.25 0 01-2.24 2.1H8.39a2.25 2.25 0 01-2.24-2.1L5.25 7.5z" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M9 10.5a3 3 0 006 0" stroke-linecap="round" stroke-linejoin="round" />
              </svg>
            </span>
            <span>Productos</span>
          </a>
          <a href="{{ route('admin.sales.sessions.index') }}" class="nav-chip {{ request()->routeIs('admin.sales.sessions.*') ? 'nav-chip-active' : '' }}">
            <span class="nav-chip-icon">
              <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke-width="1.6" stroke="currentColor">
                <path d="M4.5 8.25h15v10.5H4.5z" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M6.75 6.75h10.5v1.5H6.75z" stroke-linecap="round" stroke-linejoin="round" />
                <circle cx="12" cy="13.5" r="1.75" />
              </svg>
            </span>
            <span>Cajas</span>
          </a>
          <a href="{{ route('admin.sales.credits.index') }}" class="nav-chip {{ request()->routeIs('admin.sales.credits.*') ? 'nav-chip-active' : '' }}">
            <span class="nav-chip-icon">
              <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke-width="1.6" stroke="currentColor">
                <path d="M9 8.25h4.5m-4.5 3h4.5m-4.5 3h4.5" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M9.75 2.25h4.5L18 6v12.75A2.25 2.25 0 0115.75 21H8.25A2.25 2.25 0 016 18.75V5.25A3 3 0 019 2.25z" stroke-linecap="round" stroke-linejoin="round" />
              </svg>
            </span>
            <span>Deudas</span>
          </a>
          {{-- NUEVO: Analíticas (inline) --}}
          <a href="{{ route('admin.analytics') }}" class="nav-chip {{ request()->routeIs('admin.analytics') ? 'nav-chip-active' : '' }}">
            <span class="nav-chip-icon">
              <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke-width="1.6" stroke="currentColor">
                <path d="M4.5 19.5h15" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M7.5 19.5v-7.5a.75.75 0 01.75-.75h1.5a.75.75 0 01.75.75v7.5" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M12 19.5v-12a.75.75 0 01.75-.75h1.5a.75.75 0 01.75.75v12" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M16.5 19.5v-4.5a.75.75 0 01.75-.75h1.5a.75.75 0 01.75.75v4.5" stroke-linecap="round" stroke-linejoin="round" />
              </svg>
            </span>
            <span>Analíticas</span>
          </a>
        @endrole
        @endif

        @if($inCajera)
        @role('cajera','cajera')
          <a href="{{ route('cajera.dashboard') }}" class="nav-chip {{ request()->routeIs('cajera.dashboard') ? 'nav-chip-active' : '' }}">
            <span class="nav-chip-icon">
              <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke-width="1.6" stroke="currentColor">
                <path d="M4.5 5.25h6.75v6.75H4.5zM12.75 5.25H19.5v6.75h-6.75zM4.5 13.5h6.75v6.75H4.5zM12.75 13.5h6.75v6.75h-6.75z" stroke-linecap="round" stroke-linejoin="round" />
              </svg>
            </span>
            <span>Panel</span>
          </a>
          <a href="{{ route('cajera.orders.create') }}" class="nav-chip {{ $isOrderActive ? 'nav-chip-active' : '' }}">
            <span class="nav-chip-icon">
              <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke-width="1.6" stroke="currentColor">
                <path d="M12 4.5l6 6v8.25a1.5 1.5 0 01-1.5 1.5h-9A1.5 1.5 0 018 18.75V6A1.5 1.5 0 019.5 4.5z" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M12 4.5V9h4.5" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M9.75 14.25h4.5m-2.25-2.25v4.5" stroke-linecap="round" stroke-linejoin="round" />
              </svg>
            </span>
            <span>Facturar</span>
          </a>
        @endrole
        @endif
      </div>
    </div>

    <div class="nav-actions">
      <button
        @click="toggleTheme()
        "
        class="icon-button theme-toggle"
        :class="{ 'is-dark': theme === 'dark' }"
        :aria-label="theme === 'dark' ? 'Cambiar a modo claro' : 'Cambiar a modo oscuro'"
      >
        <svg x-cloak x-show="theme === 'dark'" class="h-5 w-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
          <path d="M12 6.75c.69 0 1.25-.56 1.25-1.25V3.5c0-.69-.56-1.25-1.25-1.25s-1.25.56-1.25 1.25V5.5c0 .69.56 1.25 1.25 1.25zM12 21.75c.69 0 1.25-.56 1.25-1.25v-1.75c0-.69-.56-1.25-1.25-1.25s-1.25.56-1.25 1.25v1.75c0 .69.56 1.25 1.25 1.25zM5.47 8.22a1.25 1.25 0 001.77-1.77L6 5.21a1.25 1.25 0 00-1.77 1.77l1.24 1.24zM18.53 17.28a1.25 1.25 0 001.77-1.77l-1.24-1.24a1.25 1.25 0 00-1.77 1.77l1.24 1.24zM3.5 12c0-.69-.56-1.25-1.25-1.25H.5C-.19 10.75-.75 11.31-.75 12s.56 1.25 1.25 1.25h1.75C2.94 13.25 3.5 12.69 3.5 12zM23.5 10.75h-1.75c-.69 0-1.25.56-1.25 1.25s.56 1.25 1.25 1.25h1.75c.69 0 1.25-.56 1.25-1.25s-.56-1.25-1.25-1.25zM5.47 17.28l-1.24 1.24a1.25 1.25 0 101.77 1.77l1.24-1.24a1.25 1.25 0 10-1.77-1.77zM18.53 6.72l1.24-1.24a1.25 1.25 0 10-1.77-1.77l-1.24 1.24a1.25 1.25 0 001.77 1.77zM12 7.75a4.25 4.25 0 100 8.5 4.25 4.25 0 000-8.5z" />
        </svg>
        <svg x-cloak x-show="theme === 'light'" class="h-5 w-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
          <path d="M21 12.79A9 9 0 1111.21 3a6.75 6.75 0 109.79 9.79z" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
      </button>

      @auth
        <div class="hidden sm:flex items-center gap-2">
          <div class="nav-avatar">{{ strtoupper(Str::substr(Auth::user()->name, 0, 2)) }}</div>
           <form method="POST" action="{{ route($logoutRoute) }}">
            @csrf
            <button class="btn-ghost">Cerrar sesion</button>
          </form>
        </div>
         <form method="POST" action="{{ route($logoutRoute) }}" class="sm:hidden">
          @csrf
          <button class="icon-button" aria-label="Cerrar sesion">
            <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke-width="1.6" stroke="currentColor">
              <path d="M15.75 9V5.25A2.25 2.25 0 0013.5 3H6.75A2.25 2.25 0 004.5 5.25v13.5A2.25 2.25 0 006.75 21H13.5a2.25 2.25 0 002.25-2.25V15" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M9 12h12m0 0l-3-3m3 3l-3 3" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
          </button>
        </form>
      @endauth
    </div>
  </div>

  <div class="modules-wrap hidden lg:block">
    <div class="modules-grid">
      <a href="{{ route($inAdmin ? 'admin.dashboard' : ($inCajera ? 'cajera.dashboard' : 'dashboard')) }}" class="module-card {{ request()->routeIs('dashboard') ? 'ring-1 ring-offset-2 ring-indigo-400' : '' }}">
        <div class="module-header">
          <span class="module-icon">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke-width="1.6" stroke="currentColor">
              <path d="M3 10.5L12 3l9 7.5" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M5.25 9.75V20.5A1.5 1.5 0 006.75 22h3.5v-5.5a.75.75 0 01.75-.75h2a.75.75 0 01.75.75V22h3.5a1.5 1.5 0 001.5-1.5V9.75" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
          </span>
          <span class="module-title">Inicio</span>
        </div>
        <p class="module-meta">Accede al tablero principal y redirecciones segun tu rol.</p>
      </a>

      @if($inAdmin)
      @role('administrador')
   

        {{-- NUEVO: Tarjeta Analíticas --}}
        <a href="{{ route('admin.analytics') }}" class="module-card {{ request()->routeIs('admin.analytics') ? 'ring-1 ring-offset-2 ring-indigo-400' : '' }}">
          <div class="module-header">
            <span class="module-icon">
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke-width="1.6" stroke="currentColor">
                <path d="M4.5 19.5h15" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M7.5 19.5v-7.5a.75.75 0 01.75-.75h1.5a.75.75 0 01.75.75v7.5" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M12 19.5v-12a.75.75 0 01.75-.75h1.5a.75.75 0 01.75.75v12" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M16.5 19.5v-4.5a.75.75 0 01.75-.75h1.5a.75.75 0 01.75.75v4.5" stroke-linecap="round" stroke-linejoin="round" />
              </svg>
            </span>
            <span class="module-title">Analíticas</span>
          </div>
          <p class="module-meta">Gráficas diarias, semanales y mensuales, y top productos.</p>
        </a>

        <a href="{{ route('admin.products.index') }}" class="module-card {{ request()->routeIs('admin.products.*') ? 'ring-1 ring-offset-2 ring-indigo-400' : '' }}">
          <div class="module-header">
            <span class="module-icon">
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke-width="1.6" stroke="currentColor">
                <path d="M8.25 7.5V6a3.75 3.75 0 017.5 0v1.5" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M5.25 7.5h13.5l-.9 11.1a2.25 2.25 0 01-2.24 2.1H8.39a2.25 2.25 0 01-2.24-2.1L5.25 7.5z" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M9 10.5a3 3 0 006 0" stroke-linecap="round" stroke-linejoin="round" />
              </svg>
            </span>
            <span class="module-title">Productos</span>
          </div>
          <p class="module-meta">Gestiona inventario, precios y disponibilidad.</p>
        </a>

        <a href="{{ route('admin.sales.sessions.index') }}" class="module-card {{ request()->routeIs('admin.sales.sessions.*') ? 'ring-1 ring-offset-2 ring-indigo-400' : '' }}">
          <div class="module-header">
            <span class="module-icon">
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke-width="1.6" stroke="currentColor">
                <path d="M4.5 8.25h15v10.5H4.5z" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M6.75 6.75h10.5v1.5H6.75z" stroke-linecap="round" stroke-linejoin="round" />
                <circle cx="12" cy="13.5" r="1.75" />
              </svg>
            </span>
            <span class="module-title">Cierre de cajas</span>
          </div>
          <p class="module-meta">Consulta aperturas, totales y genera reportes PDF.</p>
        </a>

        <a href="{{ route('admin.sales.credits.index') }}" class="module-card {{ request()->routeIs('admin.sales.credits.*') ? 'ring-1 ring-offset-2 ring-indigo-400' : '' }}">
          <div class="module-header">
            <span class="module-icon">
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke-width="1.6" stroke="currentColor">
                <path d="M9 8.25h4.5m-4.5 3h4.5m-4.5 3h4.5" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M9.75 2.25h4.5L18 6v12.75A2.25 2.25 0 0115.75 21H8.25A2.25 2.25 0 016 18.75V5.25A3 3 0 019 2.25z" stroke-linecap="round" stroke-linejoin="round" />
              </svg>
            </span>
            <span class="module-title">Deudas</span>
          </div>
          <p class="module-meta">Da seguimiento a creditos y contacta a tus clientes.</p>
        </a>

        <a href="{{ route('admin.users.index') }}" class="module-card {{ request()->routeIs('admin.users.*') ? 'ring-1 ring-offset-2 ring-indigo-400' : '' }}">
          <div class="module-header">
            <span class="module-icon">
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke-width="1.6" stroke="currentColor">
                <path d="M9 12a3.75 3.75 0 100-7.5 3.75 3.75 0 000 7.5z" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M2.25 20.25a6.75 6.75 0 0113.5 0" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M15.75 13.5a3 3 0 100-6" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M18 20.25a4.5 4.5 0 00-4.5-4.5" stroke-linecap="round" stroke-linejoin="round" />
              </svg>
            </span>
            <span class="module-title">Usuarios</span>
          </div>
          <p class="module-meta">Alta y gestion de perfiles, roles y accesos.</p>
        </a>

        <a href="{{ route('admin.rate.edit') }}" class="module-card {{ request()->routeIs('admin.rate.*') ? 'ring-1 ring-offset-2 ring-indigo-400' : '' }}">
          <div class="module-header">
            <span class="module-icon">
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke-width="1.6" stroke="currentColor">
                <path d="M12 4.5v15" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M15.75 7.5H11.25a2.25 2.25 0 100 4.5h1.5a2.25 2.25 0 010 4.5H8.25" stroke-linecap="round" stroke-linejoin="round" />
              </svg>
            </span>
            <span class="module-title">Tasa USD</span>
          </div>
          <p class="module-meta">Actualiza la tasa dolarizada para tus productos.</p>
        </a>
      @endrole
      @endif

      @if($inCajera)
      @role('cajera','cajera')
        <a href="{{ route('cajera.dashboard') }}" class="module-card {{ request()->routeIs('cajera.dashboard') ? 'ring-1 ring-offset-2 ring-indigo-400' : '' }}">
          <div class="module-header">
            <span class="module-icon">
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke-width="1.6" stroke="currentColor">
                <path d="M4.5 5.25h6.75v6.75H4.5zM12.75 5.25H19.5v6.75h-6.75zM4.5 13.5h6.75v6.75H4.5zM12.75 13.5h6.75v6.75h-6.75z" stroke-linecap="round" stroke-linejoin="round" />
              </svg>
            </span>
            <span class="module-title">Panel de caja</span>
          </div>
          <p class="module-meta">Estado de tu turno, aperturas y recordatorios importantes.</p>
        </a>

        <a href="{{ route('cajera.orders.create') }}" class="module-card {{ $isOrderActive ? 'ring-1 ring-offset-2 ring-indigo-400' : '' }}">
          <div class="module-header">
            <span class="module-icon">
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke-width="1.6" stroke="currentColor">
                <path d="M12 4.5l6 6v8.25a1.5 1.5 0 01-1.5 1.5h-9A1.5 1.5 0 018 18.75V6A1.5 1.5 0 019.5 4.5z" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M12 4.5V9h4.5" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M9.75 14.25h4.5m-2.25-2.25v4.5" stroke-linecap="round" stroke-linejoin="round" />
              </svg>
            </span>
            <span class="module-title">Nueva venta</span>
          </div>

          <p class="module-meta">Facturacion agil, pagos combinados y WhatsApp para creditos.</p>
        </a>
      @endrole
      @endif
    </div>
  </div>

  <div
    x-cloak
    x-show="open"
    x-transition.opacity
    class="nav-overlay lg:hidden"
    @click="open = false"
  ></div>

  <div
    x-cloak
    x-show="open"
    x-transition:enter="transform transition ease-out duration-200"
    x-transition:enter-start="translate-x-full"
    x-transition:enter-end="translate-x-0"
    x-transition:leave="transform transition ease-in duration-150"
    x-transition:leave-start="translate-x-0"
    x-transition:leave-end="translate-x-full"
    class="nav-sheet lg:hidden"
  >
    <div class="flex items-center justify-between">
      <div class="flex items-center gap-3">
        <span class="nav-logo">
          <img src="{{ asset('images/lupes-logo.png') }}" alt="Lupe's Lunch" class="h-9 w-9 rounded-2xl object-cover">
        </span>
        <div class="flex flex-col">
          <span class="text-strong text-sm font-semibold">Lupe's Lunch</span>
          <span class="text-subtle text-xs uppercase tracking-[0.2em]">Menu principal</span>
        </div>
      </div>
      <div class="flex items-center gap-2">
        <button
          @click="toggleTheme()"
          class="icon-button theme-toggle"
          :class="{ 'is-dark': theme === 'dark' }"
          :aria-label="theme === 'dark' ? 'Cambiar a modo claro' : 'Cambiar a modo oscuro'"
        >
          <svg x-cloak x-show="theme === 'dark'" class="h-5 w-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
            <path d="M12 6.75c.69 0 1.25-.56 1.25-1.25V3.5c0-.69-.56-1.25-1.25-1.25s-1.25.56-1.25 1.25V5.5c0 .69.56 1.25 1.25 1.25zM12 21.75c.69 0 1.25-.56 1.25-1.25v-1.75c0-.69-.56-1.25-1.25-1.25s-1.25.56-1.25 1.25v1.75c0 .69.56 1.25 1.25 1.25zM5.47 8.22a1.25 1.25 0 001.77-1.77L6 5.21a1.25 1.25 0 00-1.77 1.77l1.24 1.24zM18.53 17.28a1.25 1.25 0 001.77-1.77l-1.24-1.24a1.25 1.25 0 00-1.77 1.77l1.24 1.24zM3.5 12c0-.69-.56-1.25-1.25-1.25H.5C-.19 10.75-.75 11.31-.75 12s.56 1.25 1.25 1.25h1.75C2.94 13.25 3.5 12.69 3.5 12zM23.5 10.75h-1.75c-.69 0-1.25.56-1.25 1.25s.56 1.25 1.25 1.25h1.75c.69 0 1.25-.56 1.25-1.25s-.56-1.25-1.25-1.25zM5.47 17.28l-1.24 1.24a1.25 1.25 0 101.77 1.77l1.24-1.24a1.25 1.25 0 10-1.77-1.77zM18.53 6.72l1.24-1.24a1.25 1.25 0 10-1.77-1.77l-1.24 1.24a1.25 1.25 0 001.77 1.77zM12 7.75a4.25 4.25 0 100 8.5 4.25 4.25 0 000-8.5z" />
          </svg>
          <svg x-cloak x-show="theme === 'light'" class="h-5 w-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
            <path d="M21 12.79A9 9 0 1111.21 3a6.75 6.75 0 109.79 9.79z" stroke-linecap="round" stroke-linejoin="round" />
          </svg>
        </button>
        <button class="icon-button" @click="open = false" aria-label="Cerrar menu">
          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
            <path d="M6 6l12 12M6 18L18 6" stroke-linecap="round" stroke-linejoin="round" />
          </svg>
        </button>
      </div>
    </div>

    <div class="sheet-section">
      <p class="sheet-title">General</p>
      <a href="{{ route($inAdmin ? 'admin.dashboard' : ($inCajera ? 'cajera.dashboard' : 'dashboard')) }}" class="nav-chip {{ request()->routeIs('dashboard') ? 'nav-chip-active' : '' }}">
        <span class="nav-chip-icon">
          <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke-width="1.6" stroke="currentColor">
            <path d="M3 10.5L12 3l9 7.5" stroke-linecap="round" stroke-linejoin="round" />
            <path d="M5.25 9.75V20.5A1.5 1.5 0 006.75 22h3.5v-5.5a.75.75 0 01.75-.75h2a.75.75 0 01.75.75V22h3.5a1.5 1.5 0 001.5-1.5V9.75" stroke-linecap="round" stroke-linejoin="round" />
          </svg>
        </span>
        <span>Inicio</span>
      </a>
    </div>

    @if($inAdmin)
    @role('administrador')
      <div class="sheet-section">
        <p class="sheet-title">Administracion</p>
        <a href="{{ route('admin.dashboard') }}" class="nav-chip {{ request()->routeIs('admin.dashboard') ? 'nav-chip-active' : '' }}">
          <span class="nav-chip-icon">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke-width="1.6" stroke="currentColor">
              <path d="M4.5 19.5h15" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M7.5 19.5v-7.5a.75.75 0 01.75-.75h1.5a.75.75 0 01.75.75v7.5" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M12 19.5v-12a.75.75 0 01.75-.75h1.5a.75.75 0 01.75.75v12" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M16.5 19.5v-4.5a.75.75 0 01.75-.75h1.5a.75.75 0 01.75.75v4.5" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
          </span>
          <span>Resumen</span>
        </a>
        {{-- NUEVO: Analíticas (sheet móvil) --}}
        <a href="{{ route('admin.analytics') }}" class="nav-chip {{ request()->routeIs('admin.analytics') ? 'nav-chip-active' : '' }}">
          <span class="nav-chip-icon">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke-width="1.6" stroke="currentColor">
              <path d="M4.5 19.5h15" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M7.5 19.5v-7.5a.75.75 0 01.75-.75h1.5a.75.75 0 01.75.75v7.5" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M12 19.5v-12a.75.75 0 01.75-.75h1.5a.75.75 0 01.75.75v12" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M16.5 19.5v-4.5a.75.75 0 01.75-.75h1.5a.75.75 0 01.75.75v4.5" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
          </span>
          <span>Analíticas</span>
        </a>
        <a href="{{ route('admin.products.index') }}" class="nav-chip {{ request()->routeIs('admin.products.*') ? 'nav-chip-active' : '' }}">
          <span class="nav-chip-icon">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke-width="1.6" stroke="currentColor">
              <path d="M8.25 7.5V6a3.75 3.75 0 017.5 0v1.5" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M5.25 7.5h13.5l-.9 11.1a2.25 2.25 0 01-2.24 2.1H8.39a2.25 2.25 0 01-2.24-2.1L5.25 7.5z" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M9 10.5a3 3 0 006 0" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
          </span>
          <span>Productos</span>
        </a>
        <a href="{{ route('admin.sales.sessions.index') }}" class="nav-chip {{ request()->routeIs('admin.sales.sessions.*') ? 'nav-chip-active' : '' }}">
          <span class="nav-chip-icon">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke-width="1.6" stroke="currentColor">
              <path d="M4.5 8.25h15v10.5H4.5z" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M6.75 6.75h10.5v1.5H6.75z" stroke-linecap="round" stroke-linejoin="round" />
              <circle cx="12" cy="13.5" r="1.75" />
            </svg>
          </span>
          <span>Cajas</span>
        </a>
        <a href="{{ route('admin.sales.credits.index') }}" class="nav-chip {{ request()->routeIs('admin.sales.credits.*') ? 'nav-chip-active' : '' }}">
          <span class="nav-chip-icon">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke-width="1.6" stroke="currentColor">
              <path d="M9 8.25h4.5m-4.5 3h4.5m-4.5 3h4.5" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M9.75 2.25h4.5L18 6v12.75A2.25 2.25 0 0115.75 21H8.25A2.25 2.25 0 016 18.75V5.25A3 3 0 019 2.25z" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
          </span>
          <span>Deudas</span>
        </a>
        <a href="{{ route('admin.users.index') }}" class="nav-chip {{ request()->routeIs('admin.users.*') ? 'nav-chip-active' : '' }}">
          <span class="nav-chip-icon">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke-width="1.6" stroke="currentColor">
              <path d="M9 12a3.75 3.75 0 100-7.5 3.75 3.75 0 000 7.5z" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M2.25 20.25a6.75 6.75 0 0113.5 0" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M15.75 13.5a3 3 0 100-6" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M18 20.25a4.5 4.5 0 00-4.5-4.5" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
          </span>
          <span>Usuarios</span>
        </a>
        <a href="{{ route('admin.rate.edit') }}" class="nav-chip {{ request()->routeIs('admin.rate.*') ? 'nav-chip-active' : '' }}">
          <span class="nav-chip-icon">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke-width="1.6" stroke="currentColor">
              <path d="M12 4.5v15" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M15.75 7.5H11.25a2.25 2.25 0 100 4.5h1.5a2.25 2.25 0 010 4.5H8.25" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
          </span>
          <span>Tasa USD</span>
        </a>
      </div>
    @endrole
    @endif

    @if($inCajera)
    @role('cajera','cajera')
      <div class="sheet-section">
        <p class="sheet-title">Caja</p>
        <a href="{{ route('cajera.dashboard') }}" class="nav-chip {{ request()->routeIs('cajera.dashboard') ? 'nav-chip-active' : '' }}">
          <span class="nav-chip-icon">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke-width="1.6" stroke="currentColor">
              <path d="M4.5 5.25h6.75v6.75H4.5zM12.75 5.25H19.5v6.75h-6.75zM4.5 13.5h6.75v6.75H4.5zM12.75 13.5h6.75v6.75h-6.75z" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
          </span>
          <span>Panel de caja</span>
        </a>
        <a href="{{ route('cajera.orders.create') }}" class="nav-chip {{ $isOrderActive ? 'nav-chip-active' : '' }}">
          <span class="nav-chip-icon">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke-width="1.6" stroke="currentColor">
              <path d="M12 4.5l6 6v8.25a1.5 1.5 0 01-1.5 1.5h-9A1.5 1.5 0 018 18.75V6A1.5 1.5 0 019.5 4.5z" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M12 4.5V9h4.5" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M9.75 14.25h4.5m-2.25-2.25v4.5" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
          </span>
          <span>Nueva venta</span>
        </a>
      </div>
    @endrole
    @endif

    @auth
      <div class="sheet-section">
        <p class="sheet-title">Tu sesion</p>
        <div class="nav-user-card">
          <div class="nav-avatar">{{ strtoupper(Str::substr(Auth::user()->name, 0, 2)) }}</div>
          <div class="flex flex-col">
            <span class="text-strong text-sm font-semibold leading-tight">{{ Auth::user()->name }}</span>
            <span class="text-subtle text-xs leading-tight">{{ Auth::user()->email }}</span>
          </div>
        </div>
         <form method="POST" action="{{ route($logoutRoute) }}">
          @csrf
          <button class="btn-ghost w-full justify-center">Cerrar sesion</button>
        </form>
      </div>
    @endauth
  </div>
</nav>


