@extends('layouts.app')

@section('content')
<div class="px-6 py-12">

    {{-- CONTENEDOR PRINCIPAL --}}
    <div class="max-w-6xl mx-auto bg-white/5 backdrop-blur-xl border border-white/10 
                rounded-3xl shadow-2xl p-10 overflow-hidden">

        {{-- GRID DOS COLUMNAS --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-start">

            {{-- IMAGEN PRINCIPAL --}}
            <div class="relative">

                {{-- Glow detrás --}}
                <div class="absolute inset-0 bg-blue-500/20 blur-3xl rounded-full"></div>

                <img src="{{ asset('storage/' . $producto->imagen) }}"
                     class="relative w-full h-[420px] object-cover rounded-2xl shadow-xl 
                            transition-all duration-700 hover:scale-[1.03]">

                {{-- Etiqueta flotante de descuento --}}
                @if($producto->precio_original > 0)
                    <div class="absolute top-4 left-4 bg-red-600/90 text-white text-sm 
                                font-bold px-4 py-1 rounded-full shadow-lg tracking-wide">
                        🔥 {{ 100 - round(($producto->precio_actual / $producto->precio_original) * 100) }}% OFF
                    </div>
                @else
                    <div class="absolute top-4 left-4 bg-blue-600/90 text-white text-sm 
                                font-bold px-4 py-1 rounded-full shadow-lg tracking-wide">
                        ⭐ NUEVO
                    </div>
                @endif
            </div>

            {{-- INFORMACIÓN DEL PRODUCTO --}}
            <div class="text-white">

                {{-- TÍTULO --}}
                <h1 class="text-4xl font-extrabold mb-3 leading-snug text-blue-300">
                    {{ $producto->nombre }}
                </h1>

                {{-- DESCRIPCIÓN --}}
                <p class="text-gray-300 text-lg leading-relaxed mb-6">
                    {{ $producto->descripcion ?? 'Sin descripción disponible.' }}
                </p>

                {{-- SECCIÓN DE PRECIOS --}}
                <div class="space-y-1">
                    @if($producto->precio_original > 0)
                        <p class="line-through text-gray-500 text-lg">
                            Precio normal: ${{ number_format($producto->precio_original) }}
                        </p>
                    @endif

                    <p class="text-green-400 text-5xl font-extrabold drop-shadow-xl">
                        ${{ number_format($producto->precio_actual) }}
                    </p>
                </div>

                {{-- STOCK --}}
                <div class="mt-4 text-gray-300">
                    <span class="font-semibold">Stock disponible:</span>
                    <span class="text-blue-400">{{ $producto->stock }}</span>
                </div>

                {{-- BOTONES --}}
                <div class="mt-10 flex flex-col md:flex-row gap-5">

                    {{-- Comprar --}}
                    <a class="flex-1 bg-gradient-to-r from-blue-500 to-purple-600 py-4 
                              rounded-2xl text-center font-bold shadow-lg
                              hover:scale-[1.03] hover:shadow-2xl transition text-white text-lg">
                        Comprar Ahora ⚡
                    </a>

                    {{-- Volver --}}
                    <a href="{{ route('home') }}"
                       class="flex-1 bg-white/10 border border-white/20 py-4 rounded-2xl
                              text-center font-semibold hover:bg-white/20 backdrop-blur-md 
                              hover:scale-[1.03] transition text-white text-lg">
                        ← Volver a la tienda
                    </a>
                    @auth
                        @if(auth()->user()->role == 1)
                            <a href="{{ route('productos.edit', $producto) }}"
                               class="flex-1 bg-yellow-500/20 border border-yellow-600 py-4 rounded-2xl text-center font-semibold hover:bg-yellow-500/30 text-yellow-200">
                                ✏️ Editar Producto
                            </a>

                            <button type="button" class="admin-delete-trigger flex-1 w-full bg-red-600 text-white py-4 rounded-2xl hover:opacity-90"
                                    data-delete-url="{{ route('productos.destroy', $producto) }}">
                                🗑️ Eliminar Producto
                            </button>
                        @endif
                    @endauth
                </div>

            </div>
        </div>

        {{-- SECCIÓN DE INFORMACIÓN EXTRA --}}
        <div class="mt-12 bg-black/20 border border-white/10 rounded-2xl p-8">
            <h2 class="text-2xl text-blue-300 font-bold mb-4">
                Información del Producto
            </h2>

            <ul class="text-gray-300 leading-loose text-lg">
                <li>• Tipo de producto: <strong class="text-white">{{ $producto->tipoProducto->nombre }}</strong></li>
                <li>• Publicado el: {{ $producto->created_at->format('d M, Y') }}</li>
                <li>• Última actualización: {{ $producto->updated_at->diffForHumans() }}</li>
            </ul>
        </div>

    </div>

</div>
@endsection
