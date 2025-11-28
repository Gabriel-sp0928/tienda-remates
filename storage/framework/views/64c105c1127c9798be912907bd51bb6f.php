<nav class="navbar-tailwind flex items-center justify-between px-6 py-4">
  <!-- LOGO -->
  <a href="<?php echo e(route('home')); ?>" class="flex items-center group">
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
    <a href="<?php echo e(route('home')); ?>" 
       class="nav-link <?php echo e(request()->is('/') ? 'active' : ''); ?>">
      🛒 Tienda
    </a>

    <a href="<?php if(auth()->guard()->check()): ?><?php echo e(route('admin.productos.index')); ?><?php else: ?><?php echo e(route('productos.index')); ?><?php endif; ?>"
       class="nav-link <?php echo e((request()->is('admin/productos*') || request()->is('productos*')) ? 'active' : ''); ?>">
      📦 Productos
    </a>

    <a href="<?php echo e(route('tipo-productos.index')); ?>"
       class="nav-link <?php echo e(request()->is('tipo-productos*') ? 'active' : ''); ?>">
      🏷️ Categorías
    </a>

    <?php if(auth()->guard()->check()): ?>
      <a href="<?php echo e(route('admin.pedidos.index')); ?>"
         class="nav-link <?php echo e(request()->is('admin/pedidos*') ? 'active' : ''); ?>">
        🛒 Pedidos
      </a>
    <?php endif; ?>

    <!-- USUARIO / LOGIN -->
    <?php if(auth()->guard()->check()): ?>
      <div class="relative group">
        <button class="nav-link text-yellow-400 font-semibold flex items-center gap-1">
          👤 <?php echo e(auth()->user()->name); ?>

        </button>

        <div class="user-menu hidden group-hover:block absolute right-0 mt-0 w-48 py-2 shadow-2xl rounded-lg">
          <a href="<?php echo e(route('dashboard')); ?>" class="block px-4 py-2">⚙️ Dashboard</a>
          <hr class="border-gray-700 my-2">
          <form method="POST" action="<?php echo e(route('logout')); ?>" class="block">
            <?php echo csrf_field(); ?>
            <button type="submit" class="logout-btn block w-full text-left px-4 py-2">🚪 Cerrar sesión</button>
          </form>
        </div>
      </div>
    <?php else: ?>
      <a href="<?php echo e(route('login')); ?>" class="nav-link text-yellow-400">
        🔐 Iniciar sesión
      </a>
    <?php endif; ?>
  </div>
</nav>
<?php /**PATH C:\xampp\htdocs\tienda-remates\resources\views/partials/navbar-dark.blade.php ENDPATH**/ ?>