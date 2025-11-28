<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    public function index()
    {
        $pedidos = Pedido::with('user', 'items.producto')->latest()->paginate(15);
        return view('admin.pedidos.index', compact('pedidos'));
    }

    public function create()
    {
        $usuarios = User::all();
        $productos = Producto::all();
        return view('admin.pedidos.create', compact('usuarios', 'productos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'productos' => 'required|array',
            'productos.*.id' => 'required|exists:productos,id',
            'productos.*.cantidad' => 'required|integer|min:1',
        ]);

        $total = 0;
        $items = [];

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

        $pedido = Pedido::create([
            'user_id' => $validated['user_id'],
            'estado' => 'pendiente',
            'total' => $total
        ]);

        foreach ($items as $item) {
            $pedido->items()->create($item);
        }

        return redirect()->route('admin.pedidos.show', $pedido)->with('success', 'Pedido creado exitosamente');
    }

    public function show(Pedido $pedido)
    {
        $pedido->load('user', 'items.producto');
        return view('admin.pedidos.show', compact('pedido'));
    }

    public function edit(Pedido $pedido)
    {
        $pedido->load('items.producto');
        $usuarios = User::all();
        $productos = Producto::all();
        return view('admin.pedidos.edit', compact('pedido', 'usuarios', 'productos'));
    }

    public function update(Request $request, Pedido $pedido)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'estado' => 'required|in:pendiente,confirmado,enviado,entregado,cancelado',
            'productos' => 'required|array',
            'productos.*.id' => 'required|exists:productos,id',
            'productos.*.cantidad' => 'required|integer|min:1',
        ]);

        $total = 0;
        $items = [];

        foreach ($validated['productos'] as $prod) {
            $producto = Producto::findOrFail($prod['id']);
            $cantidad = $prod['cantidad'];

            $subtotal = $producto->precio_actual * $cantidad;
            $total += $subtotal;
            $items[] = [
                'producto_id' => $producto->id,
                'cantidad' => $cantidad,
                'precio_unitario' => $producto->precio_actual
            ];
        }

        $pedido->update([
            'user_id' => $validated['user_id'],
            'estado' => $validated['estado'],
            'total' => $total
        ]);

        $pedido->items()->delete();
        foreach ($items as $item) {
            $pedido->items()->create($item);
        }

        return redirect()->route('admin.pedidos.show', $pedido)->with('success', 'Pedido actualizado exitosamente');
    }

    public function updateEstado(Pedido $pedido, Request $request)
    {
        $request->validate([
            'estado' => 'required|in:pendiente,confirmado,enviado,entregado,cancelado'
        ]);

        $pedido->update(['estado' => $request->estado]);

        return back()->with('success', 'Estado del pedido actualizado correctamente');
    }

    public function destroy(Pedido $pedido)
    {
        $pedido->delete();
        return redirect()->route('admin.pedidos.index')->with('success', 'Pedido eliminado correctamente');
    }
}
