<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\TipoProducto;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductoController extends Controller
{
    public function index()
    {
        // Si el usuario es admin, mostrar el panel admin en vez de la vista pública
        if (auth()->check() && auth()->user()->role == 1) {
            return redirect()->route('admin.productos.index');
        }

        $productos = Producto::with('tipoProducto')
                            ->orderByDesc('created_at')
                            ->paginate(12);

        return view('productos.index', compact('productos'));
    }

    public function create()
    {
        $tipos = TipoProducto::orderBy('nombre')->get();
        return view('productos.create', compact('tipos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre'             => 'required|string|max:255',
            'tipo_producto_id'   => 'required|exists:tipo_productos,id',
            'descripcion'        => 'nullable|string',
            'precio_original'    => 'required|numeric|min:0',
            'precio_actual'      => 'required|numeric|min:0',
            'stock'              => 'required|integer|min:0',
            'imagen'             => 'nullable|image|max:4096'
        ]);

        $data = $request->only([
            'nombre',
            'tipo_producto_id',
            'descripcion',
            'precio_original',
            'precio_actual',
            'stock'
        ]);

        $data['activo'] = 1;

        if ($request->hasFile('imagen')) {
            $file = $request->file('imagen');

            $filename = Str::slug(
                pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)
            ) . '-' . time() . '.' . $file->getClientOriginalExtension();

            $path = $file->storeAs('productos', $filename, 'public');

            $data['imagen'] = $path;
        }

        Producto::create($data);

        return redirect()->route('productos.index')
                         ->with('success', 'Producto creado.');
    }

    public function show(Producto $producto)
    {
        return view('productos.show', compact('producto'));
    }

    public function edit(Producto $producto)
    {
        $tipos = TipoProducto::orderBy('nombre')->get();
        return view('productos.edit', compact('producto', 'tipos'));
    }

    public function update(Request $request, Producto $producto)
    {
        $request->validate([
            'nombre'             => 'required|string|max:255',
            'tipo_producto_id'   => 'required|exists:tipo_productos,id',
            'descripcion'        => 'nullable|string',
            'precio_original'    => 'required|numeric|min:0',
            'precio_actual'      => 'required|numeric|min:0',
            'stock'              => 'required|integer|min:0',
            'imagen'             => 'nullable|image|max:4096',
        ]);

        $data = $request->only([
            'nombre',
            'tipo_producto_id',
            'descripcion',
            'precio_original',
            'precio_actual',
            'stock'
        ]);

        $data['activo'] = 1;

        // Si suben una nueva imagen
        if ($request->hasFile('imagen')) {

            if ($producto->imagen && Storage::disk('public')->exists($producto->imagen)) {
                Storage::disk('public')->delete($producto->imagen);
            }

            $file = $request->file('imagen');

            $filename = Str::slug(
                pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)
            ) . '-' . time() . '.' . $file->getClientOriginalExtension();

            $path = $file->storeAs('productos', $filename, 'public');

            $data['imagen'] = $path;
        }

        $producto->update($data);

        return redirect()->route('productos.index')
                         ->with('success', 'Producto actualizado.');
    }

    public function destroy(Producto $producto)
    {
        if ($producto->imagen && Storage::disk('public')->exists($producto->imagen)) {
            Storage::disk('public')->delete($producto->imagen);
        }

        $producto->delete();

        return redirect()->route('admin.productos.index')
                         ->with('success', 'Producto eliminado.');
    }

    // Panel Admin - Listar productos
    public function indexAdmin()
    {
        $productos = Producto::with('tipoProducto')
                             ->orderByDesc('created_at')
                             ->paginate(15);

        return view('admin.productos.index', compact('productos'));
    }

}

