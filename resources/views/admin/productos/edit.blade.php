@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 p-8">
    <div class="max-w-2xl mx-auto">
        
        {{-- Header --}}
        <h1 class="text-4xl font-bold text-white mb-8">✏️ Editar Producto</h1>

        {{-- Formulario --}}
        <form action="{{ route('productos.update', $producto) }}" method="POST" enctype="multipart/form-data"
              class="bg-slate-700/50 backdrop-blur rounded-xl shadow-2xl border border-slate-600 p-8 space-y-6">
            @csrf
            @method('PUT')

            {{-- Nombre --}}
            <div>
                <label class="block text-white font-semibold mb-2">Nombre del Producto *</label>
                <input type="text" name="nombre" value="{{ old('nombre', $producto->nombre) }}" 
                       class="w-full bg-slate-800 border border-slate-600 text-white px-4 py-3 rounded-lg
                              focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                       placeholder="Ej: Laptop HP..." required>
                @error('nombre')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Descripción --}}
            <div>
                <label class="block text-white font-semibold mb-2">Descripción</label>
                <textarea name="descripcion" rows="4"
                          class="w-full bg-slate-800 border border-slate-600 text-white px-4 py-3 rounded-lg
                                 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                          placeholder="Descripción detallada del producto...">{{ old('descripcion', $producto->descripcion) }}</textarea>
                @error('descripcion')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tipo de Producto --}}
            <div>
                <label class="block text-white font-semibold mb-2">Tipo de Producto *</label>
                <select name="tipo_producto_id"
                        class="w-full bg-slate-800 border border-slate-600 text-white px-4 py-3 rounded-lg
                               focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                        required>
                    <option value="">-- Selecciona un tipo --</option>
                    @foreach($tipos as $tipo)
                        <option value="{{ $tipo->id }}" 
                            {{ old('tipo_producto_id', $producto->tipo_producto_id) == $tipo->id ? 'selected' : '' }}>
                            {{ $tipo->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('tipo_producto_id')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Precios en una fila --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-white font-semibold mb-2">Precio Original *</label>
                    <div class="flex items-center">
                        <span class="text-white mr-2">$</span>
                        <input type="number" name="precio_original" value="{{ old('precio_original', $producto->precio_original) }}" 
                               step="0.01" min="0"
                               class="flex-1 bg-slate-800 border border-slate-600 text-white px-4 py-3 rounded-lg
                                      focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                               required>
                    </div>
                    @error('precio_original')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-white font-semibold mb-2">Precio Actual *</label>
                    <div class="flex items-center">
                        <span class="text-white mr-2">$</span>
                        <input type="number" name="precio_actual" value="{{ old('precio_actual', $producto->precio_actual) }}" 
                               step="0.01" min="0"
                               class="flex-1 bg-slate-800 border border-slate-600 text-white px-4 py-3 rounded-lg
                                      focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                               required>
                    </div>
                    @error('precio_actual')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Stock --}}
            <div>
                <label class="block text-white font-semibold mb-2">Stock *</label>
                <input type="number" name="stock" value="{{ old('stock', $producto->stock) }}" 
                       min="0"
                       class="w-full bg-slate-800 border border-slate-600 text-white px-4 py-3 rounded-lg
                              focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                       required>
                @error('stock')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Imagen actual --}}
            @if ($producto->imagen)
                <div>
                    <label class="block text-white font-semibold mb-3">Imagen Actual</label>
                    <div class="flex items-center gap-4">
                        <img src="{{ asset('storage/' . $producto->imagen) }}" 
                             alt="{{ $producto->nombre }}" 
                             class="w-32 h-32 object-cover rounded-lg border border-slate-600">
                        <p class="text-gray-400 text-sm">Reemplaza la imagen subiendo una nueva abajo</p>
                    </div>
                </div>
            @endif

            {{-- Nueva Imagen --}}
            <div>
                <label class="block text-white font-semibold mb-2">Cambiar Imagen (opcional)</label>
                <div class="flex items-center justify-center w-full">
                    <label class="flex flex-col items-center justify-center w-full h-40 border-2 border-dashed 
                                  border-slate-600 rounded-lg cursor-pointer bg-slate-800/50 hover:bg-slate-800 transition">
                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                            <svg class="w-10 h-10 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            <p class="text-sm text-gray-400"><span class="font-semibold">Haz clic para subir</span></p>
                            <p class="text-xs text-gray-500">PNG, JPG, GIF (máx. 4MB)</p>
                        </div>
                        <input type="file" name="imagen" accept="image/*" class="hidden" id="imagen-input">
                    </label>
                </div>
                <p id="imagen-name" class="text-gray-400 text-sm mt-2"></p>
                @error('imagen')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Activo --}}
            <div>
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="activo" value="1" 
                           {{ old('activo', $producto->activo) ? 'checked' : '' }}
                           class="w-5 h-5 rounded bg-slate-800 border-slate-600 text-blue-500 focus:ring-blue-500">
                    <span class="text-white font-semibold">Producto Activo</span>
                </label>
            </div>

            {{-- Botones --}}
            <div class="flex gap-4 pt-4">
                <button type="submit" 
                        class="flex-1 bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-semibold py-3 rounded-lg
                               hover:shadow-lg hover:scale-105 transition-all duration-300">
                    ✅ Actualizar Producto
                </button>
                <a href="{{ route('admin.productos.index') }}" 
                   class="flex-1 bg-slate-600 hover:bg-slate-500 text-white font-semibold py-3 rounded-lg
                          transition-all duration-300 text-center">
                    ❌ Cancelar
                </a>
            </div>
        </form>

    </div>
</div>

<script>
    document.getElementById('imagen-input').addEventListener('change', function(e) {
        const fileName = e.target.files[0]?.name || 'No seleccionado';
        document.getElementById('imagen-name').textContent = '📁 ' + fileName;
    });
</script>
@endsection
