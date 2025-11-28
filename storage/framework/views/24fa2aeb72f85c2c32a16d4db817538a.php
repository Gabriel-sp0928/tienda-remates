

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <h1 class="mb-4">Crear Tipo de Producto</h1>

    <div class="card shadow">
        <div class="card-body">

            <form action="<?php echo e(route('tipo-productos.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>

                <div class="mb-3">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="nombre" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Descripción</label>
                    <textarea name="descripcion" class="form-control"></textarea>
                </div>

                <button class="btn btn-success">Guardar</button>
                <a href="<?php echo e(route('tipo-productos.index')); ?>" class="btn btn-secondary">Volver</a>
            </form>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\tienda-remates\resources\views/tipo_productos/create.blade.php ENDPATH**/ ?>