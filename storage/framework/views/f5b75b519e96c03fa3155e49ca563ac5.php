

<?php $__env->startSection('content'); ?>
<div class="px-6 py-10">

    <h1 class="text-4xl font-extrabold mb-12 text-white tracking-wide drop-shadow-xl">
        🛒 Gestionar Pedidos
    </h1>

    <div class="mb-6 flex gap-4">
        <a href="<?php echo e(route('admin.pedidos.create')); ?>" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition font-bold">
            ➕ Crear Nuevo Pedido
        </a>
    </div>

    <?php if(session('success')): ?>
        <div class="bg-green-500/20 border-l-4 border-green-500 text-green-300 p-4 mb-6 rounded-lg">
            ✅ <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <div class="bg-slate-700/50 backdrop-blur rounded-xl shadow-2xl overflow-hidden border border-slate-600">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-800 border-b border-slate-600">
                    <tr>
                        <th class="px-6 py-4 text-left text-white font-semibold">ID</th>
                        <th class="px-6 py-4 text-left text-white font-semibold">Cliente</th>
                        <th class="px-6 py-4 text-left text-white font-semibold">Total</th>
                        <th class="px-6 py-4 text-left text-white font-semibold">Estado</th>
                        <th class="px-6 py-4 text-left text-white font-semibold">Fecha</th>
                        <th class="px-6 py-4 text-center text-white font-semibold">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-600">
                    <?php $__empty_1 = true; $__currentLoopData = $pedidos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pedido): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-slate-600/30 transition">
                        <td class="px-6 py-4 text-gray-300 font-mono">#<?php echo e($pedido->id); ?></td>
                        <td class="px-6 py-4 text-gray-300">
                            <div class="font-semibold"><?php echo e($pedido->user->name); ?></div>
                            <div class="text-xs text-gray-500"><?php echo e($pedido->user->email); ?></div>
                        </td>
                        <td class="px-6 py-4 text-green-400 font-bold">$<?php echo e(number_format($pedido->total, 2)); ?></td>
                        <td class="px-6 py-4">
                            <form action="<?php echo e(route('admin.pedidos.updateEstado', $pedido)); ?>" method="POST" class="inline-block">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PATCH'); ?>
                                <select name="estado" class="bg-slate-700 text-white px-3 py-1 rounded text-sm border border-slate-600 hover:border-yellow-500 transition" onchange="this.form.submit()">
                                    <option value="pendiente" <?php echo e($pedido->estado == 'pendiente' ? 'selected' : ''); ?>>⏳ Pendiente</option>
                                    <option value="confirmado" <?php echo e($pedido->estado == 'confirmado' ? 'selected' : ''); ?>>✅ Confirmado</option>
                                    <option value="enviado" <?php echo e($pedido->estado == 'enviado' ? 'selected' : ''); ?>>📦 Enviado</option>
                                    <option value="entregado" <?php echo e($pedido->estado == 'entregado' ? 'selected' : ''); ?>>🎉 Entregado</option>
                                    <option value="cancelado" <?php echo e($pedido->estado == 'cancelado' ? 'selected' : ''); ?>>❌ Cancelado</option>
                                </select>
                            </form>
                        </td>
                        <td class="px-6 py-4 text-gray-400 text-sm">
                            <?php echo e($pedido->created_at->format('d/m/Y H:i')); ?>

                        </td>
                        <td class="px-6 py-4 text-center flex justify-center gap-2">
                            <a href="<?php echo e(route('admin.pedidos.show', $pedido)); ?>" 
                               class="px-4 py-2 bg-blue-500/20 text-blue-300 rounded-lg hover:bg-blue-500/30 transition font-semibold">
                                👁️ Ver
                            </a>
                            <button type="button" 
                                    onclick="if(confirm('¿Eliminar este pedido?')) { document.getElementById('deleteForm<?php echo e($pedido->id); ?>').submit(); }"
                                    class="px-4 py-2 bg-red-500/20 text-red-300 rounded-lg hover:bg-red-500/30 transition font-semibold">
                                🗑️ Eliminar
                            </button>
                            <form id="deleteForm<?php echo e($pedido->id); ?>" action="<?php echo e(route('admin.pedidos.destroy', $pedido)); ?>" method="POST" class="hidden">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                            <div class="text-lg">No hay pedidos registrados</div>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    
    <div class="mt-8">
        <?php echo e($pedidos->links()); ?>

    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\tienda-remates\resources\views/admin/pedidos/index.blade.php ENDPATH**/ ?>