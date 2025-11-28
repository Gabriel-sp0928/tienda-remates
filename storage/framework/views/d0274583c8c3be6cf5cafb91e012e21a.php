

<?php $__env->startSection('content'); ?>
<div class="container">
    <h1>Editar Producto</h1>

    <form action="<?php echo e(route('productos.update', $producto->id)); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="mb-3">
            <label>Nombre</label>
            <input type="text" name="nombre" value="<?php echo e($producto->nombre); ?>" class="form-control">
        </div>

        <div class="mb-3">
            <label>Descripción</label>
            <textarea name="descripcion" class="form-control"><?php echo e($producto->descripcion); ?></textarea>
        </div>

        <div class="mb-3">
            <label>Tipo</label>
            <select name="tipo_producto_id" class="form-control">
                <?php $__currentLoopData = $tipos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($t->id); ?>" <?php echo e($producto->tipo_producto_id == $t->id ? 'selected' : ''); ?>>
                        <?php echo e($t->nombre); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Precio Original</label>
            <input type="number" name="precio_original" value="<?php echo e($producto->precio_original); ?>" step="0.01" class="form-control">
        </div>

        <div class="mb-3">
            <label>Precio Actual</label>
            <input type="number" name="precio_actual" value="<?php echo e($producto->precio_actual); ?>" step="0.01" class="form-control">
        </div>

        <div class="mb-3">
            <label>Stock</label>
            <input type="number" name="stock" value="<?php echo e($producto->stock); ?>" class="form-control">
        </div>

        <div class="mb-3">
            <label>Imagen</label>
            <input type="file" name="imagen" class="form-control" accept="image/*">
        </div>

        <button class="btn btn-primary">Actualizar</button>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\tienda-remates\resources\views/productos/edit.blade.php ENDPATH**/ ?>