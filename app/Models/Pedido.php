<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $fillable = ['user_id', 'estado', 'total', 'descripcion'];

    protected $casts = [
        'total' => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(PedidoItem::class);
    }

    public function getEstadoColorAttribute()
    {
        return match ($this->estado) {
            'pendiente' => 'yellow',
            'confirmado' => 'blue',
            'enviado' => 'purple',
            'entregado' => 'green',
            'cancelado' => 'red',
            default => 'gray'
        };
    }
}
