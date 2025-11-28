<?php $__env->startSection('content'); ?>
<div class="px-6 py-10">
    
    
    <div class="mb-12">
        <h1 class="text-5xl font-extrabold text-white mb-2 tracking-wider drop-shadow-lg">👋 Bienvenido, <?php echo e(auth()->user()->name); ?>!</h1>
        <p class="text-gray-400 text-lg">Panel de control - Gestiona tu tienda de remates</p>
    </div>

    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
        
        <div class="bg-gradient-to-br from-blue-900 to-blue-800 rounded-2xl p-6 shadow-2xl border border-blue-700/30 hover:shadow-blue-500/30 hover:shadow-2xl transition-all hover:scale-105">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-300 text-sm font-semibold">📦 Productos Activos</p>
                    <p class="text-4xl font-bold text-white mt-2"><?php echo e($productos); ?></p>
                </div>
                <div class="text-5xl opacity-30">📦</div>
            </div>
        </div>

        
        <div class="bg-gradient-to-br from-emerald-900 to-emerald-800 rounded-2xl p-6 shadow-2xl border border-emerald-700/30 hover:shadow-emerald-500/30 hover:shadow-2xl transition-all hover:scale-105">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-emerald-300 text-sm font-semibold">🏷️ Categorías</p>
                    <p class="text-4xl font-bold text-white mt-2"><?php echo e($categorias); ?></p>
                </div>
                <div class="text-5xl opacity-30">🏷️</div>
            </div>
        </div>

        
        <div class="bg-gradient-to-br from-purple-900 to-purple-800 rounded-2xl p-6 shadow-2xl border border-purple-700/30 hover:shadow-purple-500/30 hover:shadow-2xl transition-all hover:scale-105">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-300 text-sm font-semibold">👥 Usuarios</p>
                    <p class="text-4xl font-bold text-white mt-2"><?php echo e(\App\Models\User::count()); ?></p>
                </div>
                <div class="text-5xl opacity-30">👥</div>
            </div>
        </div>

        
        <div class="bg-gradient-to-br from-rose-900 to-rose-800 rounded-2xl p-6 shadow-2xl border border-rose-700/30 hover:shadow-rose-500/30 hover:shadow-2xl transition-all hover:scale-105">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-rose-300 text-sm font-semibold">🛒 Pedidos</p>
                    <p class="text-4xl font-bold text-white mt-2"><?php echo e(\App\Models\Pedido::count()); ?></p>
                </div>
                <div class="text-5xl opacity-30">🛒</div>
            </div>
        </div>
    </div>

    
    <div class="mb-12">
        <h2 class="text-2xl font-bold text-white mb-6">⚡ Acciones Rápidas</h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <a href="<?php echo e(route('admin.productos.index')); ?>" 
               class="bg-gradient-to-r from-blue-600 to-blue-500 text-white px-6 py-4 rounded-xl font-semibold hover:shadow-lg hover:scale-105 transition-all text-center hover:from-blue-700 hover:to-blue-600">
                📦 Gestionar Productos
            </a>
            <a href="<?php echo e(route('tipo-productos.index')); ?>" 
               class="bg-gradient-to-r from-emerald-600 to-emerald-500 text-white px-6 py-4 rounded-xl font-semibold hover:shadow-lg hover:scale-105 transition-all text-center hover:from-emerald-700 hover:to-emerald-600">
                🏷️ Gestionar Categorías
            </a>
            <a href="<?php echo e(route('admin.pedidos.index')); ?>" 
               class="bg-gradient-to-r from-purple-600 to-purple-500 text-white px-6 py-4 rounded-xl font-semibold hover:shadow-lg hover:scale-105 transition-all text-center hover:from-purple-700 hover:to-purple-600">
                🛒 Ver Pedidos
            </a>
            <a href="<?php echo e(route('home')); ?>" 
               class="bg-gradient-to-r from-orange-600 to-orange-500 text-white px-6 py-4 rounded-xl font-semibold hover:shadow-lg hover:scale-105 transition-all text-center hover:from-orange-700 hover:to-orange-600">
                🏪 Ver Tienda
            </a>
        </div>
    </div>

    
    <div class="bg-gradient-to-r from-yellow-900/30 to-orange-900/30 border border-yellow-700/30 rounded-2xl p-8 text-center">
        <p class="text-gray-300 text-lg">✨ Tu tienda está funcionando perfectamente. ¡Sigue adelante!</p>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\tienda-remates\resources\views/dashboard.blade.php ENDPATH**/ ?>