<?php $__env->startSection('content'); ?>
<div class="px-6 py-12">

    
    <div class="max-w-6xl mx-auto bg-white/5 backdrop-blur-xl border border-white/10 
                rounded-3xl shadow-2xl p-10 overflow-hidden">

        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-start">

            
            <div class="relative">

                
                <div class="absolute inset-0 bg-blue-500/20 blur-3xl rounded-full"></div>

                <img src="<?php echo e(asset('storage/' . $producto->imagen)); ?>"
                     class="relative w-full h-[420px] object-cover rounded-2xl shadow-xl 
                            transition-all duration-700 hover:scale-[1.03]">

                
                <?php if($producto->precio_original > 0): ?>
                    <div class="absolute top-4 left-4 bg-red-600/90 text-white text-sm 
                                font-bold px-4 py-1 rounded-full shadow-lg tracking-wide">
                        🔥 <?php echo e(100 - round(($producto->precio_actual / $producto->precio_original) * 100)); ?>% OFF
                    </div>
                <?php else: ?>
                    <div class="absolute top-4 left-4 bg-blue-600/90 text-white text-sm 
                                font-bold px-4 py-1 rounded-full shadow-lg tracking-wide">
                        ⭐ NUEVO
                    </div>
                <?php endif; ?>
            </div>

            
            <div class="text-white">

                
                <h1 class="text-4xl font-extrabold mb-3 leading-snug text-blue-300">
                    <?php echo e($producto->nombre); ?>

                </h1>

                
                <p class="text-gray-300 text-lg leading-relaxed mb-6">
                    <?php echo e($producto->descripcion ?? 'Sin descripción disponible.'); ?>

                </p>

                
                <div class="space-y-1">
                    <?php if($producto->precio_original > 0): ?>
                        <p class="line-through text-gray-500 text-lg">
                            Precio normal: $<?php echo e(number_format($producto->precio_original)); ?>

                        </p>
                    <?php endif; ?>

                    <p class="text-green-400 text-5xl font-extrabold drop-shadow-xl">
                        $<?php echo e(number_format($producto->precio_actual)); ?>

                    </p>
                </div>

                
                <div class="mt-4 text-gray-300">
                    <span class="font-semibold">Stock disponible:</span>
                    <span class="text-blue-400"><?php echo e($producto->stock); ?></span>
                </div>

                
                <div class="mt-10 flex flex-col md:flex-row gap-5">

                    
                    <a class="flex-1 bg-gradient-to-r from-blue-500 to-purple-600 py-4 
                              rounded-2xl text-center font-bold shadow-lg
                              hover:scale-[1.03] hover:shadow-2xl transition text-white text-lg">
                        Comprar Ahora ⚡
                    </a>

                    
                    <a href="<?php echo e(route('home')); ?>"
                       class="flex-1 bg-white/10 border border-white/20 py-4 rounded-2xl
                              text-center font-semibold hover:bg-white/20 backdrop-blur-md 
                              hover:scale-[1.03] transition text-white text-lg">
                        ← Volver a la tienda
                    </a>
                    <?php if(auth()->guard()->check()): ?>
                        <?php if(auth()->user()->role == 1): ?>
                            <a href="<?php echo e(route('productos.edit', $producto)); ?>"
                               class="flex-1 bg-yellow-500/20 border border-yellow-600 py-4 rounded-2xl text-center font-semibold hover:bg-yellow-500/30 text-yellow-200">
                                ✏️ Editar Producto
                            </a>

                            <button type="button" class="admin-delete-trigger flex-1 w-full bg-red-600 text-white py-4 rounded-2xl hover:opacity-90"
                                    data-delete-url="<?php echo e(route('productos.destroy', $producto)); ?>">
                                🗑️ Eliminar Producto
                            </button>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>

            </div>
        </div>

        
        <div class="mt-12 bg-black/20 border border-white/10 rounded-2xl p-8">
            <h2 class="text-2xl text-blue-300 font-bold mb-4">
                Información del Producto
            </h2>

            <ul class="text-gray-300 leading-loose text-lg">
                <li>• Tipo de producto: <strong class="text-white"><?php echo e($producto->tipoProducto->nombre); ?></strong></li>
                <li>• Publicado el: <?php echo e($producto->created_at->format('d M, Y')); ?></li>
                <li>• Última actualización: <?php echo e($producto->updated_at->diffForHumans()); ?></li>
            </ul>
        </div>

    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\tienda-remates\resources\views/productos/show.blade.php ENDPATH**/ ?>