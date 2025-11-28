@extends('layouts.app')
@section('title', $producto->nombre)
@section('content')
<div class="row">
  <div class="col-md-6">
    <div class="card card-dark p-0">
      @if($producto->imagen)
        <img class="w-100 product-img" src="{{ asset('storage/'.$producto->imagen) }}" alt="...">
      @else
        <img class="w-100 product-img" src="https://via.placeholder.com/900x600/0f1115/7c3aed?text=Sin+imagen">
      @endif
      <div class="p-3">
        <h3>{{ $producto->nombre }} <span class="badge badge-remate ms-2">REMATE</span></h3>
        <div class="text-muted mb-2">{{ $producto->tipoProducto?->nombre }}</div>
        <div class="mb-3">
          <span class="text-decoration-line-through text-muted me-2">${{ number_format($producto->precio_original,0,',','.') }}</span>
          <span class="h4 fw-bold">${{ number_format($producto->precio_actual,0,',','.') }}</span>
        </div>
        <p class="text-muted">{{ $producto->descripcion }}</p>

        <div class="d-flex gap-2 mt-3">
          <form action="#" method="POST">
            <button class="btn btn-accent"><i class="bi bi-cart-plus me-1"></i>Agregar al carrito</button>
          </form>
          <a href="{{ route('productos.index') }}" class="btn btn-outline-light">Volver</a>
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-6">
    <div class="card card-dark p-4">
      <h5>Detalles</h5>
      <ul class="list-unstyled">
        <li><strong>Stock:</strong> {{ $producto->stock }}</li>
        <li><strong>Categoría:</strong> {{ $producto->tipoProducto?->nombre }}</li>
        <li><strong>Estado:</strong> {{ $producto->activo ? 'Activo' : 'Inactivo' }}</li>
      </ul>
    </div>
  </div>
</div>
@endsection
