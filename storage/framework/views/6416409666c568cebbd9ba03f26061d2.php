<?php if (isset($component)) { $__componentOriginal69dc84650370d1d4dc1b42d016d7226b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal69dc84650370d1d4dc1b42d016d7226b = $attributes; } ?>
<?php $component = App\View\Components\GuestLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('guest-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\GuestLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>

    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-black via-gray-900 to-black p-6 relative overflow-hidden">

        <!-- EFECTOS DE LUZ -->
        <div class="absolute inset-0 opacity-40 pointer-events-none">
            <div class="absolute w-[900px] h-[900px] bg-yellow-500/10 rounded-full blur-[200px] -top-40 -left-32 animate-pulse"></div>
            <div class="absolute w-[700px] h-[700px] bg-blue-500/10 rounded-full blur-[180px] bottom-0 right-0 animate-pulse delay-500"></div>
        </div>

        <!-- TARJETA MEGA-PREMIUM -->
        <div class="relative w-full max-w-md bg-white/5 backdrop-blur-2xl border border-white/10 rounded-3xl p-10 shadow-[0_0_80px_rgba(0,0,0,0.8)] transition duration-300 hover:shadow-[0_0_120px_rgba(255,223,0,0.25)]">

            <!-- TITULO -->
            <div class="text-center mb-10 select-none">
                
                <!-- EMOJI -->
                <div class="text-6xl mb-3 drop-shadow-[0_0_10px_rgba(255,215,0,0.65)]">
                    🏷️
                </div>

                <!-- TEXTO PRINCIPAL -->
                <h2 class="text-4xl font-extrabold text-white tracking-wide drop-shadow-lg">
                    Bienvenido a Remates
                </h2>

                <!-- SUBTITULO -->
                <p class="text-gray-300 mt-2 text-sm opacity-90">
                    Ingresa tus credenciales para continuar
                </p>
            </div>

            <!-- STATUS -->
            <?php if(session('status')): ?>
                <div class="mb-4 p-3 rounded-lg bg-green-600/30 text-green-200 border border-green-400/30 shadow">
                    <?php echo e(session('status')); ?>

                </div>
            <?php endif; ?>

            <!-- ERRORES -->
            <?php if($errors->any()): ?>
                <div class="mb-4 p-4 rounded-xl bg-red-600/20 border border-red-400/20 text-red-200 shadow-lg backdrop-blur">
                    <ul class="space-y-1 text-sm">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li>• <?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <!-- FORMULARIO -->
            <form method="POST" action="<?php echo e(route('login')); ?>" class="space-y-7">
                <?php echo csrf_field(); ?>

                <!-- EMAIL -->
                <div class="group">
                    <label class="block font-semibold text-gray-200 mb-1">Correo electrónico</label>
                    <input 
                        type="email" 
                        name="email"
                        required
                        class="w-full p-3.5 rounded-xl bg-black/30 text-white placeholder-gray-400 
                               border border-gray-600/30 focus:border-yellow-400
                               focus:ring focus:ring-yellow-500/30 transition-all duration-300 group-hover:border-yellow-400/70">
                </div>

                <!-- PASSWORD -->
                <div class="group">
                    <label class="block font-semibold text-gray-200 mb-1">Contraseña</label>
                    <input 
                        type="password" 
                        name="password"
                        required
                        class="w-full p-3.5 rounded-xl bg-black/30 text-white placeholder-gray-400 
                               border border-gray-600/30 focus:border-yellow-400 
                               focus:ring focus:ring-yellow-500/30 transition-all duration-300 group-hover:border-yellow-400/70">
                </div>

                <!-- RECORDAR -->
                <div class="flex justify-between items-center text-gray-300 text-sm">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded bg-gray-700 border-gray-500 focus:ring-yellow-400">
                        Recordarme
                    </label>

                    <a href="<?php echo e(route('password.request')); ?>" class="text-yellow-400 hover:underline">
                        ¿Olvidaste tu contraseña?
                    </a>
                </div>

                <!-- BOTÓN -->
                <button
                    class="w-full py-3.5 rounded-xl bg-gradient-to-r from-yellow-500 to-yellow-400 
                           hover:from-yellow-400 hover:to-yellow-300 
                           text-black font-extrabold tracking-wide shadow-[0_5px_35px_rgba(255,200,0,0.6)] 
                           active:scale-95 duration-150">
                    Iniciar sesión
                </button>
            </form>

            <!-- REGISTRO -->
            <p class="mt-10 text-center text-gray-300 text-sm">
                ¿No tienes cuenta?
                <a href="<?php echo e(route('register')); ?>" class="text-yellow-400 hover:underline font-semibold">
                    Regístrate aquí
                </a>
            </p>

        </div>
    </div>

    <!-- ANIMACIÓN -->
    <style>
        @keyframes pulse-soft {
            0% { opacity: 0.8; }
            50% { opacity: 1; }
            100% { opacity: 0.8; }
        }

        .animate-pulse {
            animation: pulse-soft 4s infinite ease-in-out;
        }
    </style>

 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal69dc84650370d1d4dc1b42d016d7226b)): ?>
<?php $attributes = $__attributesOriginal69dc84650370d1d4dc1b42d016d7226b; ?>
<?php unset($__attributesOriginal69dc84650370d1d4dc1b42d016d7226b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal69dc84650370d1d4dc1b42d016d7226b)): ?>
<?php $component = $__componentOriginal69dc84650370d1d4dc1b42d016d7226b; ?>
<?php unset($__componentOriginal69dc84650370d1d4dc1b42d016d7226b); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\tienda-remates\resources\views/auth/login.blade.php ENDPATH**/ ?>