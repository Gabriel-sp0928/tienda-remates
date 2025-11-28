@extends('layouts.app')

@section('content')
<div class="px-6 py-10">

    <div class="flex justify-between items-center mb-12">
        <h1 class="text-4xl font-extrabold text-white tracking-wide drop-shadow-xl">
            🛒 Remates Disponibles
        </h1>
        @auth
            <a href="{{ route('cliente.pedidos.index') }}" class="bg-gradient-to-r from-purple-600 to-purple-500 text-white px-6 py-3 rounded-lg font-semibold hover:shadow-lg hover:scale-105 transition-all">
                📋 Mis Pedidos
            </a>
        @endauth
    </div>

    <div id="carrito" class="hidden fixed bottom-6 right-6 bg-slate-800 rounded-xl shadow-2xl border border-slate-600 p-6 w-80 z-40">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold text-white">🛒 Mi Carrito</h3>
            <button onclick="toggleCarrito()" class="text-gray-400 hover:text-white">✕</button>
        </div>
        <div id="itemsCarrito" class="space-y-2 mb-4 max-h-80 overflow-y-auto">
            <p class="text-gray-400 text-sm">Tu carrito está vacío</p>
        </div>
        <div class="border-t border-slate-600 pt-4">
            <p class="text-white font-bold mb-4">Total: $<span id="totalCarrito">0</span></p>
            @auth
                <button onclick="confirmarPedido()" class="w-full bg-gradient-to-r from-green-600 to-green-500 text-white py-2 rounded-lg font-semibold hover:shadow-lg transition">
                    ✅ Confirmar Pedido
                </button>
            @else
                <a href="{{ route('login') }}" class="block w-full text-center bg-gradient-to-r from-blue-600 to-blue-500 text-white py-2 rounded-lg font-semibold hover:shadow-lg transition">
                    🔐 Inicia sesión para comprar
                </a>
            @endauth
        </div>
    </div>

    <button onclick="toggleCarrito()" id="btnCarrito" class="hidden fixed bottom-6 right-6 bg-gradient-to-r from-blue-600 to-blue-500 text-white px-6 py-3 rounded-full shadow-lg hover:shadow-2xl transition z-40">
        🛒 <span id="conteoCarrito">0</span>
    </button>

    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-10">

        @foreach ($productos as $p)
        <div class="relative group rounded-2xl shadow-xl overflow-hidden
                    transition-all duration-300 border border-white/10
                    hover:border-blue-400/40 hover:-translate-y-2
                    hover:shadow-blue-500/20 hover:shadow-2xl"
             style="background: rgba(255,255,255,0.06); backdrop-filter: blur(14px);">

            {{-- Efecto borde neon animado --}}
            <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition duration-500 pointer-events-none"
                 style="background: radial-gradient(circle at top right, rgba(0,150,255,0.25), transparent 60%);">
            </div>

            {{-- Imagen Premium --}}
            <div class="relative overflow-hidden h-72 bg-gradient-to-br from-slate-700 to-slate-800">
                <img src="{{ asset('storage/' . $p->imagen) }}"
                     alt="{{ $p->nombre }}"
                     class="w-full h-full object-cover transition-transform duration-700 ease-out
                            group-hover:scale-125 group-hover:rotate-1 filter group-hover:brightness-125
                            shadow-2xl">
                
                {{-- Overlay oscuro --}}
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition duration-300"></div>
                
                {{-- Etiqueta descuento o nuevo --}}
                @if($p->precio_original > 0)
                    <span class="absolute top-4 left-4 bg-gradient-to-r from-red-600 via-red-500 to-orange-500 
                                   text-white text-xs font-bold px-4 py-2 rounded-full shadow-2xl border border-red-400/30
                                   backdrop-blur-sm">
                        🔥 -{{ 100 - round(($p->precio_actual / $p->precio_original) * 100) }}%
                    </span>
                @else
                    <span class="absolute top-4 left-4 bg-gradient-to-r from-blue-600 via-blue-500 to-cyan-500 
                                   text-white text-xs font-bold px-4 py-2 rounded-full shadow-2xl border border-blue-400/30
                                   backdrop-blur-sm">
                        ⭐ NUEVO
                    </span>
                @endif
            </div>

            {{-- Contenido --}}
            <div class="p-5 relative z-10">

                {{-- Nombre --}}
                <h2 class="text-xl font-bold text-white mb-1
                           group-hover:text-blue-300 transition duration-300">
                    {{ $p->nombre }}
                </h2>

                {{-- Descripción --}}
                <p class="text-sm text-gray-300 h-14 overflow-hidden leading-tight">
                    {{ $p->descripcion }}
                </p>

                {{-- Precios --}}
                <div class="mt-4">
                    @if($p->precio_original > 0)
                        <span class="line-through text-gray-500 text-sm">
                            ${{ number_format($p->precio_original) }}
                        </span>
                    @endif

                    <span class="text-green-400 text-3xl font-extrabold block mt-1 drop-shadow-lg">
                        ${{ number_format($p->precio_actual) }}
                    </span>
                </div>

                {{-- Botón --}}
                <a href="{{ route('productos.show', $p) }}"
                   class="mt-6 w-full block text-center py-3 rounded-xl font-semibold text-white
                          bg-gradient-to-r from-blue-500 to-indigo-600 shadow-lg
                          hover:shadow-2xl hover:scale-[1.05] transition-all duration-300
                          tracking-wide">
                    Ver Oferta ⭐
                </a>

            </div>
        </div>
        @endforeach

    </div>
</div>
@endsection
