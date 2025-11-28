<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Producto extends Model
{
    use HasFactory;

    // Campos que se pueden llenar desde formularios
    protected $fillable = [
        'tipo_producto_id',
        'nombre',
        'descripcion',
        'precio_original',
        'precio_actual',
        'stock',
        'imagen',
        'activo',
    ];

    // Relación: cada producto pertenece a un tipo de producto
    public function tipoProducto()
    {
        return $this->belongsTo(TipoProducto::class);
    }
}
