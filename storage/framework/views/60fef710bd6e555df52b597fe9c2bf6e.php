

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <h1 class="mb-4">Editar Tipo de Producto</h1>

    <div class="card shadow">
        <div class="card-body">

            <form action="<?php echo e(route('tipo-productos.update', $tipoProducto)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <div class="mb-3">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="nombre" class="form-control" value="<?php echo e($tipoProducto->nombre); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Descripción</label>
                    <textarea name="descripcion" class="form-control"><?php echo e($tipoProducto->descripcion); ?></textarea>
                </div>

                <button class="btn btn-primary">Actualizar</button>
                <a href="<?php echo e(route('tipo-productos.index')); ?>" class="btn btn-secondary">Volver</a>
            </form>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\tienda-remates\resources\views/tipo_productos/edit.blade.php ENDPATH**/ ?>