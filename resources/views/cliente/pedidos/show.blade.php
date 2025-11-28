@extends('layouts.app')

@section('content')
<div class="px-6 py-10">

    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('cliente.pedidos.index') }}" class="text-blue-400 hover:text-blue-300 transition">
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

    @if ($errors->any())
        <div class="bg-red-500/20 border-l-4 border-red-500 text-red-300 p-4 mb-6 rounded-lg">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        {{-- INFORMACIÓN DEL PEDIDO --}}
        <div class="lg:col-span-2">
            <div class="bg-slate-700/50 backdrop-blur rounded-xl shadow-2xl border border-slate-600 p-8 mb-8">
                <h2 class="text-2xl font-bold text-white mb-6">📋 Detalles del Pedido</h2>

                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div>
                        <p class="text-gray-400 text-sm">Número de Pedido</p>
                        <p class="text-white font-semibold text-lg">#{{ $pedido->id }}</p>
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
            </div>

            {{-- ITEMS DEL PEDIDO --}}
            <div class="bg-slate-700/50 backdrop-blur rounded-xl shadow-2xl border border-slate-600 p-8">
                <h2 class="text-2xl font-bold text-white mb-6">📦 Productos en el Pedido</h2>

                <div class="space-y-4">
                    @forelse ($pedido->items as $item)
                    <div class="bg-slate-800/50 rounded-lg p-4 flex items-center gap-4 hover:bg-slate-800 transition">
                        <div class="flex-1">
                            <h3 class="text-white font-semibold text-lg">{{ $item->producto->nombre }}</h3>
                            <p class="text-gray-400 text-sm">Cantidad: <span class="font-bold">{{ $item->cantidad }}</span></p>
                        </div>
                        <div class="text-right">
                            <p class="text-green-400 font-bold">${{ number_format($item->precio_unitario, 2) }} c/u</p>
                            <p class="text-gray-400 text-sm">Subtotal: <span class="text-green-300 font-semibold">${{ number_format($item->cantidad * $item->precio_unitario, 2) }}</span></p>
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
                <h3 class="text-xl font-bold text-white mb-6">⚙️ Estado del Pedido</h3>

                <div class="bg-slate-800/50 rounded-lg p-4 mb-6">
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

                @if ($pedido->estado === 'pendiente')
                    <form action="{{ route('cliente.pedidos.cancelar', $pedido) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" 
                                onclick="return confirm('¿Cancelar este pedido?')"
                                class="w-full px-4 py-3 bg-red-600/80 text-white rounded-lg hover:bg-red-700 transition font-semibold">
                            ❌ Cancelar Pedido
                        </button>
                    </form>
                @else
                    <div class="text-center text-gray-400">
                        <p class="text-sm">No puedes cancelar este pedido</p>
                    </div>
                @endif

                <div class="mt-6 pt-6 border-t border-slate-600">
                    <a href="{{ route('home') }}" class="block text-center py-2 text-blue-400 hover:text-blue-300 transition font-semibold">
                        🛒 Continuar Comprando
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
