@extends('layouts.app')

@section('content')
<div class="px-6 py-10">

    <h1 class="text-4xl font-extrabold mb-12 text-white tracking-wide drop-shadow-xl">
        🛒 Gestionar Pedidos
    </h1>

    <div class="mb-6 flex gap-4">
        <a href="{{ route('admin.pedidos.create') }}" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition font-bold">
            ➕ Crear Nuevo Pedido
        </a>
    </div>

    @if (session('success'))
        <div class="bg-green-500/20 border-l-4 border-green-500 text-green-300 p-4 mb-6 rounded-lg">
            ✅ {{ session('success') }}
        </div>
    @endif

    <div class="bg-slate-700/50 backdrop-blur rounded-xl shadow-2xl overflow-hidden border border-slate-600">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-800 border-b border-slate-600">
                    <tr>
                        <th class="px-6 py-4 text-left text-white font-semibold">ID</th>
                        <th class="px-6 py-4 text-left text-white font-semibold">Cliente</th>
                        <th class="px-6 py-4 text-left text-white font-semibold">Total</th>
                        <th class="px-6 py-4 text-left text-white font-semibold">Estado</th>
                        <th class="px-6 py-4 text-left text-white font-semibold">Fecha</th>
                        <th class="px-6 py-4 text-center text-white font-semibold">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-600">
                    @forelse ($pedidos as $pedido)
                    <tr class="hover:bg-slate-600/30 transition">
                        <td class="px-6 py-4 text-gray-300 font-mono">#{{ $pedido->id }}</td>
                        <td class="px-6 py-4 text-gray-300">
                            <div class="font-semibold">{{ $pedido->user->name }}</div>
                            <div class="text-xs text-gray-500">{{ $pedido->user->email }}</div>
                        </td>
                        <td class="px-6 py-4 text-green-400 font-bold">${{ number_format($pedido->total, 2) }}</td>
                        <td class="px-6 py-4">
                            <form action="{{ route('admin.pedidos.updateEstado', $pedido) }}" method="POST" class="inline-block">
                                @csrf
                                @method('PATCH')
                                <select name="estado" class="bg-slate-700 text-white px-3 py-1 rounded text-sm border border-slate-600 hover:border-yellow-500 transition" onchange="this.form.submit()">
                                    <option value="pendiente" {{ $pedido->estado == 'pendiente' ? 'selected' : '' }}>⏳ Pendiente</option>
                                    <option value="confirmado" {{ $pedido->estado == 'confirmado' ? 'selected' : '' }}>✅ Confirmado</option>
                                    <option value="enviado" {{ $pedido->estado == 'enviado' ? 'selected' : '' }}>📦 Enviado</option>
                                    <option value="entregado" {{ $pedido->estado == 'entregado' ? 'selected' : '' }}>🎉 Entregado</option>
                                    <option value="cancelado" {{ $pedido->estado == 'cancelado' ? 'selected' : '' }}>❌ Cancelado</option>
                                </select>
                            </form>
                        </td>
                        <td class="px-6 py-4 text-gray-400 text-sm">
                            {{ $pedido->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-6 py-4 text-center flex justify-center gap-2">
                            <a href="{{ route('admin.pedidos.show', $pedido) }}" 
                               class="px-4 py-2 bg-blue-500/20 text-blue-300 rounded-lg hover:bg-blue-500/30 transition font-semibold">
                                👁️ Ver
                            </a>
                            <button type="button" 
                                    onclick="if(confirm('¿Eliminar este pedido?')) { document.getElementById('deleteForm{{ $pedido->id }}').submit(); }"
                                    class="px-4 py-2 bg-red-500/20 text-red-300 rounded-lg hover:bg-red-500/30 transition font-semibold">
                                🗑️ Eliminar
                            </button>
                            <form id="deleteForm{{ $pedido->id }}" action="{{ route('admin.pedidos.destroy', $pedido) }}" method="POST" class="hidden">
                                @csrf
                                @method('DELETE')
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                            <div class="text-lg">No hay pedidos registrados</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Paginación --}}
    <div class="mt-8">
        {{ $pedidos->links() }}
    </div>

</div>
@endsection
