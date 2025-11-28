<?php

use Illuminate\Support\Facades\Route;

// Controladores
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\TipoProductoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\ClientePedidoController;

// **DASHBOARD — solo debe existir una ruta**
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Página principal — lista de productos para clientes
Route::get('/', [ProductoController::class, 'index'])->name('home');

// Rutas protegidas
Route::middleware('auth')->group(function () {

    // CRUD Productos (público)
    Route::resource('productos', ProductoController::class);

    // CRUD Tipo de Producto
    Route::resource('tipo-productos', TipoProductoController::class);

    // Pedidos del Cliente
    Route::get('/mis-pedidos', [ClientePedidoController::class, 'misPedidos'])->name('cliente.pedidos.index');
    Route::get('/mis-pedidos/{pedido}', [ClientePedidoController::class, 'verPedido'])->name('cliente.pedidos.show');
    Route::post('/pedidos/crear', [ClientePedidoController::class, 'crearPedido'])->name('cliente.pedidos.crear');
    Route::patch('/mis-pedidos/{pedido}/cancelar', [ClientePedidoController::class, 'cancelarPedido'])->name('cliente.pedidos.cancelar');

    // Perfil de usuario
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Rutas del ADMIN - Accesibles para usuarios autenticados
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    
    // CRUD de Productos para Admin
    Route::get('/productos', [ProductoController::class, 'indexAdmin'])->name('productos.index');
    
    // CRUD de Pedidos
    Route::resource('pedidos', PedidoController::class);
    Route::patch('/pedidos/{pedido}/estado', [PedidoController::class, 'updateEstado'])->name('pedidos.updateEstado');
});


require __DIR__.'/auth.php';
