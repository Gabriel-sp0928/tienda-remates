<nav class="navbar-tailwind flex items-center justify-between px-6 py-4">
  <!-- LOGO -->
  <a href="{{ route('home') }}" class="flex items-center group">
    <div class="brand-icon group-hover:scale-110 transition-transform">
      🏷️
    </div>
    <div class="brand-text">
      <strong>Remates</strong>
      <span>Ofertas reales todos los días</span>
    </div>
  </a>

  <!-- LINKS -->
  <div class="flex items-center gap-8">
    <a href="{{ route('home') }}" 
       class="nav-link {{ request()->is('/') ? 'active' : '' }}">
      🛒 Tienda
    </a>

    <a href="@auth{{ route('admin.productos.index') }}@else{{ route('productos.index') }}@endauth"
       class="nav-link {{ (request()->is('admin/productos*') || request()->is('productos*')) ? 'active' : '' }}">
      📦 Productos
    </a>

    <a href="{{ route('tipo-productos.index') }}"
       class="nav-link {{ request()->is('tipo-productos*') ? 'active' : '' }}">
      🏷️ Categorías
    </a>

    @auth
      <a href="{{ route('admin.pedidos.index') }}"
         class="nav-link {{ request()->is('admin/pedidos*') ? 'active' : '' }}">
        🛒 Pedidos
      </a>
    @endauth

    <!-- USUARIO / LOGIN -->
    @auth
      <div class="relative group">
        <button class="nav-link text-yellow-400 font-semibold flex items-center gap-1">
          👤 {{ auth()->user()->name }}
        </button>

        <div class="user-menu hidden group-hover:block absolute right-0 mt-0 w-48 py-2 shadow-2xl rounded-lg">
          <a href="{{ route('dashboard') }}" class="block px-4 py-2">⚙️ Dashboard</a>
          <hr class="border-gray-700 my-2">
          <form method="POST" action="{{ route('logout') }}" class="block">
            @csrf
            <button type="submit" class="logout-btn block w-full text-left px-4 py-2">🚪 Cerrar sesión</button>
          </form>
        </div>
      </div>
    @else
      <a href="{{ route('login') }}" class="nav-link text-yellow-400">
        🔐 Iniciar sesión
      </a>
    @endauth
  </div>
</nav>
