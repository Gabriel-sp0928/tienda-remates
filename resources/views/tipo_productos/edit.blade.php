@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Editar Tipo de Producto</h1>

    <div class="card shadow">
        <div class="card-body">

            <form action="{{ route('tipo-productos.update', $tipoProducto) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="nombre" class="form-control" value="{{ $tipoProducto->nombre }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Descripción</label>
                    <textarea name="descripcion" class="form-control">{{ $tipoProducto->descripcion }}</textarea>
                </div>

                <button class="btn btn-primary">Actualizar</button>
                <a href="{{ route('tipo-productos.index') }}" class="btn btn-secondary">Volver</a>
            </form>

        </div>
    </div>
</div>
@endsection
