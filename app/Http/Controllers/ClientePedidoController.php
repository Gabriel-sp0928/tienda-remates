<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Producto;
use Illuminate\Http\Request;

class ClientePedidoController extends Controller
{
    // Mostrar mis pedidos
    public function misPedidos()
    {
        $pedidos = auth()->user()->pedidos()->latest()->paginate(10);
        return view('cliente.pedidos.index', compact('pedidos'));
    }

    // Ver detalle de mi pedido
    public function verPedido(Pedido $pedido)
    {
        // Verificar que el pedido pertenece al usuario autenticado
        if ($pedido->user_id !== auth()->id()) {
            abort(403);
        }

        $pedido->load('items.producto');
        return view('cliente.pedidos.show', compact('pedido'));
    }

    // Crear un nuevo pedido (carrito)
    public function crearPedido(Request $request)
    {
        $validated = $request->validate([
            'productos' => 'required|array',
            'productos.*.id' => 'required|exists:productos,id',
            'productos.*.cantidad' => 'required|integer|min:1'
        ]);

        $total = 0;
        $items = [];

        // Validar y calcular total
        foreach ($validated['productos'] as $prod) {
            $producto = Producto::findOrFail($prod['id']);
            $cantidad = $prod['cantidad'];

            if ($producto->stock < $cantidad) {
                return back()->withErrors("Stock insuficiente para {$producto->nombre}");
            }

            $subtotal = $producto->precio_actual * $cantidad;
            $total += $subtotal;
            $items[] = [
                'producto_id' => $producto->id,
                'cantidad' => $cantidad,
                'precio_unitario' => $producto->precio_actual
            ];
        }

        // Crear el pedido
        $pedido = auth()->user()->pedidos()->create([
            'estado' => 'pendiente',
            'total' => $total
        ]);

        // Agregar items
        foreach ($items as $item) {
            $pedido->items()->create($item);
        }

        return redirect()->route('cliente.pedidos.show', $pedido)->with('success', 'Pedido creado exitosamente');
    }

    // Cancelar pedido
    public function cancelarPedido(Pedido $pedido)
    {
        if ($pedido->user_id !== auth()->id()) {
            abort(403);
        }

        if ($pedido->estado !== 'pendiente') {
            return back()->withErrors('Solo puedes cancelar pedidos pendientes');
        }

        $pedido->update(['estado' => 'cancelado']);
        return back()->with('success', 'Pedido cancelado exitosamente');
    }
}
