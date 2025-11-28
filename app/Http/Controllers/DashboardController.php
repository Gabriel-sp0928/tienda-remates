<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\TipoProducto;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $productos = Producto::count();
        $categorias = TipoProducto::count();
        $usuarios = User::count();

        return view('dashboard', compact('productos', 'categorias', 'usuarios'));
    }
}
