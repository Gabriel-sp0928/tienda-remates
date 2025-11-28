<?php $__env->startSection('content'); ?>
<div class="px-6 py-10">

    <h1 class="text-4xl font-extrabold mb-12 text-white tracking-wide drop-shadow-xl text-center">
        🏷️ Categorías de Productos
    </h1>

    <?php if(auth()->guard()->check()): ?>
        <div class="max-w-7xl mx-auto mb-6 flex justify-end">
            <a href="<?php echo e(route('tipo-productos.create')); ?>"
               class="bg-gradient-to-r from-green-500 to-emerald-600 text-white px-6 py-3 rounded-lg font-semibold hover:shadow-lg hover:scale-105 transition-all duration-300">
                + Nueva Categoría
            </a>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

        <?php $__empty_1 = true; $__currentLoopData = $tipos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tipo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="relative group rounded-2xl shadow-xl overflow-hidden
                    transition-all duration-300 border border-white/10
                    hover:border-emerald-400/40 hover:-translate-y-2
                    hover:shadow-emerald-500/20 hover:shadow-2xl"
             style="background: rgba(255,255,255,0.06); backdrop-filter: blur(14px);">

            
            <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition duration-500 pointer-events-none"
                 style="background: radial-gradient(circle at top right, rgba(16,185,129,0.25), transparent 60%);"></div>

            
            <div class="relative overflow-hidden bg-gradient-to-br from-emerald-600 to-emerald-800 h-40 flex items-center justify-center">
                <span class="text-6xl">🏷️</span>
            </div>

            
            <div class="p-6 relative z-10">

                
                <h2 class="text-2xl font-bold text-white mb-2
                           group-hover:text-emerald-300 transition duration-300">
                    <?php echo e($tipo->nombre); ?>

                </h2>

                
                <p class="text-sm text-gray-400 mb-6 line-clamp-3">
                    <?php echo e($tipo->descripcion ?? 'Sin descripción'); ?>

                </p>

                
                <?php if(auth()->guard()->check()): ?>
                <div class="flex gap-2">
                    <a href="<?php echo e(route('tipo-productos.edit', $tipo)); ?>"
                       class="flex-1 text-center py-2 rounded-lg bg-yellow-500/20 text-yellow-300 hover:bg-yellow-500/30 transition font-semibold">
                        ✏️ Editar
                    </a>
                    <button type="button" class="flex-1 py-2 rounded-lg bg-red-500/20 text-red-300 hover:bg-red-500/30 transition font-semibold"
                            onclick="if(confirm('¿Eliminar esta categoría?')) { document.getElementById('deleteForm<?php echo e($tipo->id); ?>').submit(); }">
                        🗑️ Eliminar
                    </button>
                    <form id="deleteForm<?php echo e($tipo->id); ?>" action="<?php echo e(route('tipo-productos.destroy', $tipo)); ?>" method="POST" class="hidden">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                    </form>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="col-span-full text-center py-12">
            <p class="text-gray-400 text-lg">No hay categorías registradas</p>
        </div>
        <?php endif; ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\tienda-remates\resources\views/tipo_productos/index.blade.php ENDPATH**/ ?>