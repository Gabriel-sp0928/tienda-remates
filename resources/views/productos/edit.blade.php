@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Editar Producto</h1>

    <form action="{{ route('productos.update', $producto->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nombre</label>
            <input type="text" name="nombre" value="{{ $producto->nombre }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Descripción</label>
            <textarea name="descripcion" class="form-control">{{ $producto->descripcion }}</textarea>
        </div>

        <div class="mb-3">
            <label>Tipo</label>
            <select name="tipo_producto_id" class="form-control">
                @foreach($tipos as $t)
                    <option value="{{ $t->id }}" {{ $producto->tipo_producto_id == $t->id ? 'selected' : '' }}>
                        {{ $t->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Precio Original</label>
            <input type="number" name="precio_original" value="{{ $producto->precio_original }}" step="0.01" class="form-control">
        </div>

        <div class="mb-3">
            <label>Precio Actual</label>
            <input type="number" name="precio_actual" value="{{ $producto->precio_actual }}" step="0.01" class="form-control">
        </div>

        <div class="mb-3">
            <label>Stock</label>
            <input type="number" name="stock" value="{{ $producto->stock }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Imagen</label>
            <input type="file" name="imagen" class="form-control" accept="image/*">
        </div>

        <button class="btn btn-primary">Actualizar</button>
    </form>
</div>
@endsection
