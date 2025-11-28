@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 p-8">
    <div class="max-w-4xl mx-auto">
        
        {{-- Header --}}
        <a href="{{ route('admin.productos.index') }}" class="text-blue-400 hover:text-blue-300 font-semibold mb-6 inline-block">
            ← Volver a Productos
        </a>

        {{-- Card Principal --}}
        <div class="bg-slate-700/50 backdrop-blur rounded-xl shadow-2xl border border-slate-600 overflow-hidden">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 p-8">
                
                {{-- Imagen --}}
                <div>
                    @if ($producto->imagen)
                        <img src="{{ asset('storage/' . $producto->imagen) }}" 
                             alt="{{ $producto->nombre }}"
                             class="w-full h-96 object-cover rounded-lg border border-slate-600 shadow-lg">
                    @else
                        <div class="w-full h-96 bg-slate-800 rounded-lg border border-slate-600 flex items-center justify-center">
                            <span class="text-gray-400 text-lg">Sin imagen</span>
                        </div>
                    @endif
                </div>

                {{-- Información --}}
                <div class="space-y-6">
                    
                    {{-- Nombre --}}
                    <div>
                        <h1 class="text-4xl font-bold text-white mb-2">{{ $producto->nombre }}</h1>
                        <p class="text-gray-400">ID: #{{ $producto->id }}</p>
                    </div>

                    {{-- Tipo --}}
                    <div>
                        <span class="text-gray-400 text-sm">TIPO</span>
                        <p class="text-white font-semibold text-lg">{{ $producto->tipoProducto->nombre ?? 'N/A' }}</p>
                    </div>

                    {{-- Precios --}}
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-slate-800/50 p-4 rounded-lg border border-slate-600">
                            <span class="text-gray-400 text-sm">Precio Original</span>
                            <p class="text-xl font-bold text-gray-300 line-through mt-1">
                                ${{ number_format($producto->precio_original) }}
                            </p>
                        </div>
                        <div class="bg-green-900/30 p-4 rounded-lg border border-green-600">
                            <span class="text-green-400 text-sm">Precio Actual</span>
                            <p class="text-3xl font-bold text-green-400 mt-1">
                                ${{ number_format($producto->precio_actual) }}
                            </p>
                        </div>
                    </div>

                    {{-- Descuento --}}
                    @if ($producto->precio_original > 0)
                        <div class="bg-red-900/30 p-4 rounded-lg border border-red-600">
                            <span class="text-red-400 text-sm">DESCUENTO</span>
                            <p class="text-2xl font-bold text-red-400 mt-1">
                                -{{ 100 - round(($producto->precio_actual / $producto->precio_original) * 100) }}%
                            </p>
                        </div>
                    @endif

                    {{-- Stock --}}
                    <div>
                        <span class="text-gray-400 text-sm">STOCK</span>
                        <p class="text-white font-semibold text-lg mt-1">
                            <span class="px-3 py-1 rounded-full {{ $producto->stock > 10 ? 'bg-green-500/30 text-green-300' : 'bg-yellow-500/30 text-yellow-300' }}">
                                {{ $producto->stock }} unidades
                            </span>
                        </p>
                    </div>

                    {{-- Estado --}}
                    <div>
                        <span class="text-gray-400 text-sm">ESTADO</span>
                        <p class="mt-1">
                            @if ($producto->activo)
                                <span class="px-4 py-2 rounded-full bg-blue-500/30 text-blue-300 font-semibold">
                                    ✅ Activo
                                </span>
                            @else
                                <span class="px-4 py-2 rounded-full bg-gray-500/30 text-gray-300 font-semibold">
                                    ⛔ Inactivo
                                </span>
                            @endif
                        </p>
                    </div>

                    {{-- Fechas --}}
                    <div class="pt-4 border-t border-slate-600 space-y-2 text-sm text-gray-400">
                        <p>Creado: {{ $producto->created_at->format('d/m/Y H:i') }}</p>
                        <p>Actualizado: {{ $producto->updated_at->format('d/m/Y H:i') }}</p>
                    </div>

                </div>

            </div>

            {{-- Descripción --}}
            @if ($producto->descripcion)
                <div class="border-t border-slate-600 p-8">
                    <h2 class="text-2xl font-bold text-white mb-4">Descripción</h2>
                    <p class="text-gray-300 leading-relaxed">
                        {{ $producto->descripcion }}
                    </p>
                </div>
            @endif

            {{-- Botones de Acción --}}
            <div class="border-t border-slate-600 p-8 flex gap-4">
                <a href="{{ route('productos.edit', $producto) }}" 
                   class="flex-1 bg-gradient-to-r from-yellow-500 to-yellow-600 text-white font-semibold py-3 rounded-lg
                          hover:shadow-lg hover:scale-105 transition-all duration-300 text-center">
                    ✏️ Editar
                </a>
                <form action="{{ route('productos.destroy', $producto) }}" method="POST" class="flex-1"
                      onsubmit="return confirm('¿Estás seguro de que deseas eliminar este producto?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full bg-gradient-to-r from-red-500 to-red-600 text-white font-semibold py-3 rounded-lg
                                       hover:shadow-lg hover:scale-105 transition-all duration-300">
                        🗑️ Eliminar
                    </button>
                </form>
            </div>

        </div>

    </div>
</div>
@endsection
