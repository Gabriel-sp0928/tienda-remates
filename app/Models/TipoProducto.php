<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TipoProducto extends Model
{
    use HasFactory;

    // Campos que se pueden llenar desde formularios
    protected $fillable = [
        'nombre',
        'descripcion',
    ];

    // Relación: un tipo de producto tiene muchos productos
    public function productos()
    {
        return $this->hasMany(Producto::class);
    }
}
