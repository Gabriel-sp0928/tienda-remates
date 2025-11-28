<?php

namespace App\Http\Controllers;

use App\Models\TipoProducto;
use Illuminate\Http\Request;

class TipoProductoController extends Controller
{
public function index()
{
    $tipos = TipoProducto::all();
    return view('tipo_productos.index', compact('tipos'));
}


    public function create()
    {
        return view('tipo_productos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:120|unique:tipo_productos,nombre',
            'descripcion' => 'nullable|string|max:1000',
        ]);

        TipoProducto::create($request->only('nombre','descripcion'));

        return redirect()->route('tipo-productos.index')->with('success','Categoría creada.');
    }

    public function edit(TipoProducto $tipoProducto)
    {
        return view('tipo_productos.edit', compact('tipoProducto'));
    }

    public function update(Request $request, TipoProducto $tipoProducto)
    {
        $request->validate([
            'nombre' => 'required|string|max:120|unique:tipo_productos,nombre,'.$tipoProducto->id,
            'descripcion' => 'nullable|string|max:1000',
        ]);

        $tipoProducto->update($request->only('nombre','descripcion'));

        return redirect()->route('tipo-productos.index')->with('success','Categoría actualizada.');
    }

    public function destroy(TipoProducto $tipoProducto)
    {
        $tipoProducto->delete();
        return redirect()->route('tipo-productos.index')->with('success','Categoría eliminada.');
    }
}
