@extends('layouts.app')

@section('content')
<div class="px-6 py-10">

    <h1 class="text-4xl font-extrabold mb-12 text-white tracking-wide drop-shadow-xl">
        🛒 Mis Pedidos
    </h1>

    @if (session('success'))
        <div class="bg-green-500/20 border-l-4 border-green-500 text-green-300 p-4 mb-6 rounded-lg">
            ✅ {{ session('success') }}
        </div>
    @endif

    @if ($pedidos->count() > 0)
        <div class="bg-slate-700/50 backdrop-blur rounded-xl shadow-2xl overflow-hidden border border-slate-600">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-slate-800 border-b border-slate-600">
                        <tr>
                            <th class="px-6 py-4 text-left text-white font-semibold">Número de Pedido</th>
                            <th class="px-6 py-4 text-left text-white font-semibold">Total</th>
                            <th class="px-6 py-4 text-left text-white font-semibold">Estado</th>
                            <th class="px-6 py-4 text-left text-white font-semibold">Fecha</th>
                            <th class="px-6 py-4 text-center text-white font-semibold">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-600">
                        @foreach ($pedidos as $pedido)
                        <tr class="hover:bg-slate-600/30 transition">
                            <td class="px-6 py-4 text-gray-300 font-mono">#{{ $pedido->id }}</td>
                            <td class="px-6 py-4 text-green-400 font-bold">${{ number_format($pedido->total, 2) }}</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-sm font-semibold
                                    @switch($pedido->estado)
                                        @case('pendiente')
                                            bg-yellow-500/30 text-yellow-300
                                            @break
                                        @case('confirmado')
                                            bg-blue-500/30 text-blue-300
                                            @break
                                        @case('enviado')
                                            bg-purple-500/30 text-purple-300
                                            @break
                                        @case('entregado')
                                            bg-green-500/30 text-green-300
                                            @break
                                        @case('cancelado')
                                            bg-red-500/30 text-red-300
                                            @break
                                    @endswitch">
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
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-400 text-sm">
                                {{ $pedido->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="{{ route('cliente.pedidos.show', $pedido) }}" 
                                   class="px-4 py-2 bg-blue-500/20 text-blue-300 rounded-lg hover:bg-blue-500/30 transition font-semibold">
                                    👁️ Ver
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Paginación --}}
        <div class="mt-8">
            {{ $pedidos->links() }}
        </div>
    @else
        <div class="bg-slate-700/50 backdrop-blur rounded-xl shadow-2xl border border-slate-600 p-12 text-center">
            <p class="text-gray-400 text-lg mb-6">No tienes pedidos registrados</p>
            <a href="{{ route('home') }}" class="inline-block bg-gradient-to-r from-blue-600 to-blue-500 text-white px-6 py-3 rounded-lg font-semibold hover:shadow-lg hover:scale-105 transition-all">
                🛒 Ir a la Tienda
            </a>
        </div>
    @endif

</div>
@endsection
