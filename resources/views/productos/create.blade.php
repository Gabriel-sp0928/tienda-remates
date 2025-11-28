@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <h1 class="mb-4">✨ Crear Nuevo Producto</h1>

            <form action="{{ route('productos.store') }}" method="POST" enctype="multipart/form-data" class="needs-validation">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nombre del Producto *</label>
                    <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" 
                           value="{{ old('nombre') }}" required>
                    @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Tipo de Producto *</label>
                    <select name="tipo_producto_id" class="form-control @error('tipo_producto_id') is-invalid @enderror" required>
                        <option value="">-- Selecciona un tipo --</option>
                        @foreach($tipos as $t)
                            <option value="{{ $t->id }}" {{ old('tipo_producto_id') == $t->id ? 'selected' : '' }}>
                                {{ $t->nombre }}
                            </option>
                        @endforeach
                    </select>
                    @error('tipo_producto_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Descripción</label>
                    <textarea name="descripcion" class="form-control @error('descripcion') is-invalid @enderror" 
                              rows="3" placeholder="Describe el producto...">{{ old('descripcion') }}</textarea>
                    @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Precio Original *</label>
                        <input type="number" name="precio_original" step="0.01" 
                               class="form-control @error('precio_original') is-invalid @enderror" 
                               value="{{ old('precio_original') }}" required>
                        @error('precio_original') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Precio Actual (con descuento) *</label>
                        <input type="number" name="precio_actual" step="0.01" 
                               class="form-control @error('precio_actual') is-invalid @enderror" 
                               value="{{ old('precio_actual') }}" required>
                        @error('precio_actual') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Stock *</label>
                    <input type="number" name="stock" 
                           class="form-control @error('stock') is-invalid @enderror" 
                           value="{{ old('stock') }}" required>
                    @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Imagen del Producto</label>
                    <input type="file" name="imagen" accept="image/*" 
                           class="form-control @error('imagen') is-invalid @enderror">
                    <small class="text-muted">JPG, PNG (máx 4MB)</small>
                    @error('imagen') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success btn-lg">
                        ✅ Crear Producto
                    </button>
                    <a href="{{ route('productos.index') }}" class="btn btn-secondary btn-lg">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
