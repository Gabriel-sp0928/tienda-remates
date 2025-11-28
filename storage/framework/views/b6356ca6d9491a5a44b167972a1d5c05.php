

<?php $__env->startSection('content'); ?>
<div class="px-6 py-10">

    <div class="flex items-center gap-4 mb-8">
        <a href="<?php echo e(route('admin.pedidos.index')); ?>" class="text-blue-400 hover:text-blue-300 transition">
            ← Volver
        </a>
        <h1 class="text-4xl font-extrabold text-white tracking-wide drop-shadow-lg">
            ➕ Crear Nuevo Pedido
        </h1>
    </div>

    <?php if($errors->any()): ?>
        <div class="bg-red-500/20 border-l-4 border-red-500 text-red-300 p-4 mb-6 rounded-lg">
            <ul class="list-disc list-inside">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('admin.pedidos.store')); ?>" method="POST" class="space-y-8">
        <?php echo csrf_field(); ?>

        
        <div class="bg-slate-700/50 backdrop-blur rounded-xl shadow-2xl border border-slate-600 p-8">
            <h2 class="text-2xl font-bold text-white mb-6">👤 Seleccionar Cliente</h2>

            <div class="mb-6">
                <label for="user_id" class="block text-gray-300 font-semibold mb-3">Cliente</label>
                <select name="user_id" id="user_id" required class="w-full bg-slate-700 text-white px-4 py-3 rounded-lg border border-slate-600 hover:border-yellow-500 focus:border-yellow-500 transition">
                    <option value="">-- Seleccionar cliente --</option>
                    <?php $__currentLoopData = $usuarios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $usuario): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($usuario->id); ?>" <?php echo e(old('user_id') == $usuario->id ? 'selected' : ''); ?>>
                            <?php echo e($usuario->name); ?> (<?php echo e($usuario->email); ?>)
                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php $__errorArgs = ['user_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="text-red-400 text-sm mt-2"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
        </div>

        
        <div class="bg-slate-700/50 backdrop-blur rounded-xl shadow-2xl border border-slate-600 p-8">
            <h2 class="text-2xl font-bold text-white mb-6">📦 Agregar Productos</h2>

            <div id="productos-container" class="space-y-4 mb-6">
                <div class="producto-row bg-slate-800/50 rounded-lg p-4 flex items-end gap-4">
                    <div class="flex-1">
                        <label class="block text-gray-300 font-semibold mb-2">Producto</label>
                        <select name="productos[0][id]" required class="w-full bg-slate-700 text-white px-3 py-2 rounded border border-slate-600 hover:border-yellow-500 focus:border-yellow-500 transition">
                            <option value="">-- Seleccionar producto --</option>
                            <?php $__currentLoopData = $productos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $producto): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($producto->id); ?>" data-precio="<?php echo e($producto->precio_actual); ?>" data-stock="<?php echo e($producto->stock); ?>">
                                    <?php echo e($producto->nombre); ?> - Stock: <?php echo e($producto->stock); ?> ($<?php echo number_format($producto->precio_actual, 2); ?>)
                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="w-24">
                        <label class="block text-gray-300 font-semibold mb-2">Cantidad</label>
                        <input type="number" name="productos[0][cantidad]" value="1" min="1" required 
                               class="w-full bg-slate-700 text-white px-3 py-2 rounded border border-slate-600 hover:border-yellow-500 focus:border-yellow-500 transition">
                    </div>
                    <button type="button" class="px-4 py-2 bg-red-600/80 text-white rounded-lg hover:bg-red-700 transition remove-producto">
                        🗑️
                    </button>
                </div>
            </div>

            <button type="button" id="agregar-producto" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition font-semibold">
                ➕ Agregar Otro Producto
            </button>
        </div>

        
        <div class="bg-slate-700/50 backdrop-blur rounded-xl shadow-2xl border border-slate-600 p-8">
            <h2 class="text-2xl font-bold text-white mb-6">💰 Resumen</h2>

            <div class="bg-slate-800/50 rounded-lg p-6 mb-6">
                <div class="flex justify-between items-center mb-4">
                    <span class="text-gray-300">Subtotal:</span>
                    <span class="text-white font-semibold text-lg" id="subtotal">$0.00</span>
                </div>
                <div class="border-t border-slate-600 pt-4 flex justify-between items-center">
                    <span class="text-white font-bold text-xl">Total:</span>
                    <span class="text-green-400 font-bold text-3xl" id="total">$0.00</span>
                </div>
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition font-bold text-lg">
                ✅ Crear Pedido
            </button>
        </div>

    </form>

</div>

<script>
let contador = 1;

document.getElementById('agregar-producto').addEventListener('click', function() {
    const container = document.getElementById('productos-container');
    const nuevaFila = document.createElement('div');
    nuevaFila.className = 'producto-row bg-slate-800/50 rounded-lg p-4 flex items-end gap-4';
    nuevaFila.innerHTML = `
        <div class="flex-1">
            <label class="block text-gray-300 font-semibold mb-2">Producto</label>
            <select name="productos[${contador}][id]" required class="w-full bg-slate-700 text-white px-3 py-2 rounded border border-slate-600 hover:border-yellow-500 focus:border-yellow-500 transition">
                <option value="">-- Seleccionar producto --</option>
                <?php $__currentLoopData = $productos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $producto): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($producto->id); ?>" data-precio="<?php echo e($producto->precio_actual); ?>" data-stock="<?php echo e($producto->stock); ?>">
                        <?php echo e($producto->nombre); ?> - Stock: <?php echo e($producto->stock); ?> ($<?php echo e(number_format($producto->precio_actual, 2)); ?>)
                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="w-24">
            <label class="block text-gray-300 font-semibold mb-2">Cantidad</label>
            <input type="number" name="productos[${contador}][cantidad]" value="1" min="1" required 
                   class="w-full bg-slate-700 text-white px-3 py-2 rounded border border-slate-600 hover:border-yellow-500 focus:border-yellow-500 transition">
        </div>
        <button type="button" class="px-4 py-2 bg-red-600/80 text-white rounded-lg hover:bg-red-700 transition remove-producto">
            🗑️
        </button>
    `;
    container.appendChild(nuevaFila);
    contador++;
    actualizarTotal();
});

document.addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-producto')) {
        e.target.closest('.producto-row').remove();
        actualizarTotal();
    }
});

document.addEventListener('change', function(e) {
    if (e.target.name.includes('[id]') || e.target.name.includes('[cantidad]')) {
        actualizarTotal();
    }
});

document.addEventListener('input', function(e) {
    if (e.target.name.includes('[cantidad]')) {
        actualizarTotal();
    }
});

function actualizarTotal() {
    let total = 0;
    document.querySelectorAll('.producto-row').forEach(row => {
        const select = row.querySelector('select');
        const cantidad = row.querySelector('input[type="number"]');
        
        if (select.value && cantidad.value) {
            const opcion = select.options[select.selectedIndex];
            const precio = parseFloat(opcion.dataset.precio) || 0;
            const cant = parseInt(cantidad.value) || 0;
            total += precio * cant;
        }
    });
    
    document.getElementById('subtotal').textContent = '$' + total.toFixed(2);
    document.getElementById('total').textContent = '$' + total.toFixed(2);
}

actualizarTotal();
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\tienda-remates\resources\views/admin/pedidos/create.blade.php ENDPATH**/ ?>