<x-guest-layout>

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
            @if (session('status'))
                <div class="mb-4 p-3 rounded-lg bg-green-600/30 text-green-200 border border-green-400/30 shadow">
                    {{ session('status') }}
                </div>
            @endif

            <!-- ERRORES -->
            @if ($errors->any())
                <div class="mb-4 p-4 rounded-xl bg-red-600/20 border border-red-400/20 text-red-200 shadow-lg backdrop-blur">
                    <ul class="space-y-1 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- FORMULARIO -->
            <form method="POST" action="{{ route('login') }}" class="space-y-7">
                @csrf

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

                    <a href="{{ route('password.request') }}" class="text-yellow-400 hover:underline">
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
                <a href="{{ route('register') }}" class="text-yellow-400 hover:underline font-semibold">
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

</x-guest-layout>
