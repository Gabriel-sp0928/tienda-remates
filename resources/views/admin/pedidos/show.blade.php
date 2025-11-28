@extends('layouts.app')

@section('content')
<div class="px-6 py-10">

    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('admin.pedidos.index') }}" class="text-blue-400 hover:text-blue-300 transition">
            ← Volver
        </a>
        <h1 class="text-4xl font-extrabold text-white tracking-wide drop-shadow-lg">
            🛒 Pedido #{{ $pedido->id }}
        </h1>
    </div>

    @if (session('success'))
        <div class="bg-green-500/20 border-l-4 border-green-500 text-green-300 p-4 mb-6 rounded-lg">
            ✅ {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        {{-- INFORMACIÓN DEL PEDIDO --}}
        <div class="lg:col-span-2">
            <div class="bg-slate-700/50 backdrop-blur rounded-xl shadow-2xl border border-slate-600 p-8 mb-8">
                <h2 class="text-2xl font-bold text-white mb-6">📋 Información del Pedido</h2>

                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div>
                        <p class="text-gray-400 text-sm">Cliente</p>
                        <p class="text-white font-semibold text-lg">{{ $pedido->user->name }}</p>
                        <p class="text-gray-500 text-sm">{{ $pedido->user->email }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-sm">Total</p>
                        <p class="text-green-400 font-bold text-3xl">${{ number_format($pedido->total, 2) }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-sm">Fecha de Pedido</p>
                        <p class="text-white font-semibold">{{ $pedido->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-sm">Última Actualización</p>
                        <p class="text-white font-semibold">{{ $pedido->updated_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>

                <div class="border-t border-slate-600 pt-6">
                    <p class="text-gray-400 text-sm mb-2">Estado</p>
                    <form action="{{ route('admin.pedidos.updateEstado', $pedido) }}" method="POST" class="flex gap-2">
                        @csrf
                        @method('PATCH')
                        <select name="estado" class="flex-1 bg-slate-700 text-white px-4 py-2 rounded-lg border border-slate-600 hover:border-yellow-500 transition">
                            <option value="pendiente" {{ $pedido->estado == 'pendiente' ? 'selected' : '' }}>⏳ Pendiente</option>
                            <option value="confirmado" {{ $pedido->estado == 'confirmado' ? 'selected' : '' }}>✅ Confirmado</option>
                            <option value="enviado" {{ $pedido->estado == 'enviado' ? 'selected' : '' }}>📦 Enviado</option>
                            <option value="entregado" {{ $pedido->estado == 'entregado' ? 'selected' : '' }}>🎉 Entregado</option>
                            <option value="cancelado" {{ $pedido->estado == 'cancelado' ? 'selected' : '' }}>❌ Cancelado</option>
                        </select>
                        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition font-semibold">
                            Actualizar
                        </button>
                    </form>
                </div>
            </div>

            {{-- ITEMS DEL PEDIDO --}}
            <div class="bg-slate-700/50 backdrop-blur rounded-xl shadow-2xl border border-slate-600 p-8">
                <h2 class="text-2xl font-bold text-white mb-6">📦 Productos del Pedido</h2>

                <div class="space-y-4">
                    @forelse ($pedido->items as $item)
                    <div class="bg-slate-800/50 rounded-lg p-4 flex items-center gap-4 hover:bg-slate-800 transition">
                        <div class="flex-1">
                            <h3 class="text-white font-semibold">{{ $item->producto->nombre }}</h3>
                            <p class="text-gray-400 text-sm">Cantidad: {{ $item->cantidad }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-green-400 font-bold">${{ number_format($item->precio_unitario, 2) }}</p>
                            <p class="text-gray-400 text-sm">Subtotal: ${{ number_format($item->cantidad * $item->precio_unitario, 2) }}</p>
                        </div>
                    </div>
                    @empty
                    <p class="text-gray-400">Este pedido no contiene productos</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- SIDEBAR --}}
        <div>
            <div class="bg-slate-700/50 backdrop-blur rounded-xl shadow-2xl border border-slate-600 p-8 sticky top-20">
                <h3 class="text-xl font-bold text-white mb-6">⚙️ Acciones</h3>

                <a href="{{ route('admin.pedidos.edit', $pedido) }}" class="w-full block text-center px-4 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold mb-4">
                    ✏️ Editar Pedido
                </a>

                <button type="button" 
                        onclick="if(confirm('¿Eliminar este pedido?')) { document.getElementById('deleteForm').submit(); }"
                        class="w-full px-4 py-3 bg-red-600/80 text-white rounded-lg hover:bg-red-700 transition font-semibold mb-4">
                    🗑️ Eliminar Pedido
                </button>

                <form id="deleteForm" action="{{ route('admin.pedidos.destroy', $pedido) }}" method="POST" class="hidden">
                    @csrf
                    @method('DELETE')
                </form>

                <div class="bg-slate-800/50 rounded-lg p-4">
                    <p class="text-gray-400 text-sm mb-2">Estado Actual</p>
                    <p class="text-white font-bold text-lg">
                        @switch($pedido->estado)
                            @case('pendiente')
                                ⏳ Pendiente
                                @break
                            @case('confirmado')
                                ✅ Confirmado
                                @break
                            @case('enviado')
                                📦 Enviado
                                @break
                            @case('entregado')
                                🎉 Entregado
                                @break
                            @case('cancelado')
                                ❌ Cancelado
                                @break
                        @endswitch
                    </p>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
