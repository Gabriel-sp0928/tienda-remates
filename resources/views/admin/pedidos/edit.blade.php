@extends('layouts.app')

@section('content')
<div class="px-6 py-10">

    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('admin.pedidos.index') }}" class="text-blue-400 hover:text-blue-300 transition">
            ← Volver
        </a>
        <h1 class="text-4xl font-extrabold text-white tracking-wide drop-shadow-lg">
            ✏️ Editar Pedido #{{ $pedido->id }}
        </h1>
    </div>

    @if ($errors->any())
        <div class="bg-red-500/20 border-l-4 border-red-500 text-red-300 p-4 mb-6 rounded-lg">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.pedidos.update', $pedido) }}" method="POST" class="space-y-8">
        @csrf
        @method('PUT')

        {{-- SELECCIONAR CLIENTE --}}
        <div class="bg-slate-700/50 backdrop-blur rounded-xl shadow-2xl border border-slate-600 p-8">
            <h2 class="text-2xl font-bold text-white mb-6">👤 Cliente</h2>

            <div class="mb-6">
                <label for="user_id" class="block text-gray-300 font-semibold mb-3">Cliente</label>
                <select name="user_id" id="user_id" required class="w-full bg-slate-700 text-white px-4 py-3 rounded-lg border border-slate-600 hover:border-yellow-500 focus:border-yellow-500 transition">
                    @foreach ($usuarios as $usuario)
                        <option value="{{ $usuario->id }}" {{ $pedido->user_id == $usuario->id ? 'selected' : '' }}>
                            {{ $usuario->name }} ({{ $usuario->email }})
                        </option>
                    @endforeach
                </select>
                @error('user_id')
                    <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- ESTADO DEL PEDIDO --}}
        <div class="bg-slate-700/50 backdrop-blur rounded-xl shadow-2xl border border-slate-600 p-8">
            <h2 class="text-2xl font-bold text-white mb-6">📊 Estado del Pedido</h2>

            <div class="mb-6">
                <label for="estado" class="block text-gray-300 font-semibold mb-3">Estado</label>
                <select name="estado" id="estado" required class="w-full bg-slate-700 text-white px-4 py-3 rounded-lg border border-slate-600 hover:border-yellow-500 focus:border-yellow-500 transition">
                    <option value="pendiente" {{ $pedido->estado == 'pendiente' ? 'selected' : '' }}>⏳ Pendiente</option>
                    <option value="confirmado" {{ $pedido->estado == 'confirmado' ? 'selected' : '' }}>✅ Confirmado</option>
                    <option value="enviado" {{ $pedido->estado == 'enviado' ? 'selected' : '' }}>📦 Enviado</option>
                    <option value="entregado" {{ $pedido->estado == 'entregado' ? 'selected' : '' }}>🎉 Entregado</option>
                    <option value="cancelado" {{ $pedido->estado == 'cancelado' ? 'selected' : '' }}>❌ Cancelado</option>
                </select>
                @error('estado')
                    <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- PRODUCTOS DEL PEDIDO --}}
        <div class="bg-slate-700/50 backdrop-blur rounded-xl shadow-2xl border border-slate-600 p-8">
            <h2 class="text-2xl font-bold text-white mb-6">📦 Productos del Pedido</h2>

            <div id="productos-container" class="space-y-4 mb-6">
                @foreach ($pedido->items as $index => $item)
                <div class="producto-row bg-slate-800/50 rounded-lg p-4 flex items-end gap-4">
                    <div class="flex-1">
                        <label class="block text-gray-300 font-semibold mb-2">Producto</label>
                        <select name="productos[{{ $index }}][id]" required class="w-full bg-slate-700 text-white px-3 py-2 rounded border border-slate-600 hover:border-yellow-500 focus:border-yellow-500 transition">
                            @foreach ($productos as $producto)
                                <option value="{{ $producto->id }}" data-precio="{{ $producto->precio_actual }}" data-stock="{{ $producto->stock }}" 
                                        {{ $item->producto_id == $producto->id ? 'selected' : '' }}>
                                    {{ $producto->nombre }} - Stock: {{ $producto->stock }} (${{ number_format($producto->precio_actual, 2) }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="w-24">
                        <label class="block text-gray-300 font-semibold mb-2">Cantidad</label>
                        <input type="number" name="productos[{{ $index }}][cantidad]" value="{{ $item->cantidad }}" min="1" required 
                               class="w-full bg-slate-700 text-white px-3 py-2 rounded border border-slate-600 hover:border-yellow-500 focus:border-yellow-500 transition">
                    </div>
                    <button type="button" class="px-4 py-2 bg-red-600/80 text-white rounded-lg hover:bg-red-700 transition remove-producto">
                        🗑️
                    </button>
                </div>
                @endforeach
            </div>

            <button type="button" id="agregar-producto" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition font-semibold">
                ➕ Agregar Producto
            </button>
        </div>

        {{-- RESUMEN Y ENVIAR --}}
        <div class="bg-slate-700/50 backdrop-blur rounded-xl shadow-2xl border border-slate-600 p-8">
            <h2 class="text-2xl font-bold text-white mb-6">💰 Resumen</h2>

            <div class="bg-slate-800/50 rounded-lg p-6 mb-6">
                <div class="flex justify-between items-center mb-4">
                    <span class="text-gray-300">Subtotal:</span>
                    <span class="text-white font-semibold text-lg" id="subtotal">$0.00</span>
                </div>
                <div class="border-t border-slate-600 pt-4 flex justify-between items-center">
                    <span class="text-white font-bold text-xl">Total:</span>
                    <span class="text-green-400 font-bold text-3xl" id="total">$0.00</span>
                </div>
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition font-bold text-lg">
                ✅ Guardar Cambios
            </button>
        </div>

    </form>

</div>

<script>
let contador = {{ $pedido->items->count() }};

document.getElementById('agregar-producto').addEventListener('click', function() {
    const container = document.getElementById('productos-container');
    const nuevaFila = document.createElement('div');
    nuevaFila.className = 'producto-row bg-slate-800/50 rounded-lg p-4 flex items-end gap-4';
    nuevaFila.innerHTML = `
        <div class="flex-1">
            <label class="block text-gray-300 font-semibold mb-2">Producto</label>
            <select name="productos[${contador}][id]" required class="w-full bg-slate-700 text-white px-3 py-2 rounded border border-slate-600 hover:border-yellow-500 focus:border-yellow-500 transition">
                <option value="">-- Seleccionar producto --</option>
                @foreach ($productos as $producto)
                    <option value="{{ $producto->id }}" data-precio="{{ $producto->precio_actual }}" data-stock="{{ $producto->stock }}">
                        {{ $producto->nombre }} - Stock: {{ $producto->stock }} (${{ number_format($producto->precio_actual, 2) }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="w-24">
            <label class="block text-gray-300 font-semibold mb-2">Cantidad</label>
            <input type="number" name="productos[${contador}][cantidad]" value="1" min="1" required 
                   class="w-full bg-slate-700 text-white px-3 py-2 rounded border border-slate-600 hover:border-yellow-500 focus:border-yellow-500 transition">
        </div>
        <button type="button" class="px-4 py-2 bg-red-600/80 text-white rounded-lg hover:bg-red-700 transition remove-producto">
            🗑️
        </button>
    `;
    container.appendChild(nuevaFila);
    contador++;
    actualizarTotal();
});

document.addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-producto')) {
        e.target.closest('.producto-row').remove();
        actualizarTotal();
    }
});

document.addEventListener('change', function(e) {
    if (e.target.name.includes('[id]') || e.target.name.includes('[cantidad]')) {
        actualizarTotal();
    }
});

document.addEventListener('input', function(e) {
    if (e.target.name.includes('[cantidad]')) {
        actualizarTotal();
    }
});

function actualizarTotal() {
    let total = 0;
    document.querySelectorAll('.producto-row').forEach(row => {
        const select = row.querySelector('select');
        const cantidad = row.querySelector('input[type="number"]');
        
        if (select.value && cantidad.value) {
            const opcion = select.options[select.selectedIndex];
            const precio = parseFloat(opcion.dataset.precio) || 0;
            const cant = parseInt(cantidad.value) || 0;
            total += precio * cant;
        }
    });
    
    document.getElementById('subtotal').textContent = '$' + total.toFixed(2);
    document.getElementById('total').textContent = '$' + total.toFixed(2);
}

actualizarTotal();
</script>

@endsection
