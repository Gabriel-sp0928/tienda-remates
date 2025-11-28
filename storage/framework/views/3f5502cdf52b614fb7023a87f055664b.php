

<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 p-8">
    <div class="max-w-7xl mx-auto">
        
        
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-4xl font-bold text-white">📦 Gestionar Productos</h1>
            <a href="<?php echo e(route('productos.create')); ?>" 
               class="bg-gradient-to-r from-green-500 to-emerald-600 text-white px-6 py-3 rounded-lg font-semibold hover:shadow-lg hover:scale-105 transition-all duration-300">
                ➕ Nuevo Producto
            </a>
        </div>

        
        <?php if($errors->any()): ?>
            <div class="bg-red-500/20 border-l-4 border-red-500 text-red-300 p-4 mb-6 rounded">
                <strong>Error:</strong>
                <ul class="mt-2">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li>• <?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if(session('success')): ?>
            <div class="bg-green-500/20 border-l-4 border-green-500 text-green-300 p-4 mb-6 rounded">
                ✅ <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        
        <div class="bg-slate-700/50 backdrop-blur rounded-xl shadow-2xl overflow-hidden border border-slate-600">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-slate-800 border-b border-slate-600">
                        <tr>
                            <th class="px-6 py-4 text-left text-white font-semibold">ID</th>
                            <th class="px-6 py-4 text-left text-white font-semibold">Nombre</th>
                            <th class="px-6 py-4 text-left text-white font-semibold">Tipo</th>
                            <th class="px-6 py-4 text-left text-white font-semibold">Precio Original</th>
                            <th class="px-6 py-4 text-left text-white font-semibold">Precio Actual</th>
                            <th class="px-6 py-4 text-left text-white font-semibold">Stock</th>
                            <th class="px-6 py-4 text-left text-white font-semibold">Estado</th>
                            <th class="px-6 py-4 text-center text-white font-semibold">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-600">
                        <?php $__empty_1 = true; $__currentLoopData = $productos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $producto): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="hover:bg-slate-600/30 transition duration-200">
                                <td class="px-6 py-4 text-gray-300"><?php echo e($producto->id); ?></td>
                                <td class="px-6 py-4 text-white font-medium"><?php echo e($producto->nombre); ?></td>
                                <td class="px-6 py-4 text-gray-300"><?php echo e($producto->tipoProducto->nombre ?? 'N/A'); ?></td>
                                <td class="px-6 py-4 text-gray-300">$<?php echo e(number_format($producto->precio_original)); ?></td>
                                <td class="px-6 py-4 text-green-400 font-semibold">$<?php echo e(number_format($producto->precio_actual)); ?></td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-full text-sm font-semibold
                                        <?php echo e($producto->stock > 10 ? 'bg-green-500/30 text-green-300' : 'bg-yellow-500/30 text-yellow-300'); ?>">
                                        <?php echo e($producto->stock); ?>

                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <?php if($producto->activo): ?>
                                        <span class="px-3 py-1 rounded-full text-sm font-semibold bg-blue-500/30 text-blue-300">
                                            ✅ Activo
                                        </span>
                                    <?php else: ?>
                                        <span class="px-3 py-1 rounded-full text-sm font-semibold bg-gray-500/30 text-gray-300">
                                            ⛔ Inactivo
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex justify-center gap-2">
                                        
                                        <a href="<?php echo e(route('productos.show', $producto)); ?>" 
                                           class="bg-blue-500/30 hover:bg-blue-500/50 text-blue-300 px-3 py-2 rounded transition duration-200">
                                            👁️
                                        </a>
                                        
                                        <a href="<?php echo e(route('productos.edit', $producto)); ?>" 
                                           class="bg-yellow-500/30 hover:bg-yellow-500/50 text-yellow-300 px-3 py-2 rounded transition duration-200">
                                            ✏️
                                        </a>
                                        
                                        <form action="<?php echo e(route('productos.destroy', $producto)); ?>" method="POST" class="inline"
                                              onsubmit="return confirm('¿Estás seguro de que deseas eliminar este producto?');">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="bg-red-500/30 hover:bg-red-500/50 text-red-300 px-3 py-2 rounded transition duration-200">
                                                🗑️
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="8" class="px-6 py-8 text-center text-gray-400">
                                    No hay productos disponibles
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        
        <?php if($productos->hasPages()): ?>
            <div class="mt-8">
                <?php echo e($productos->links()); ?>

            </div>
        <?php endif; ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\tienda-remates\resources\views/admin/productos/index.blade.php ENDPATH**/ ?>