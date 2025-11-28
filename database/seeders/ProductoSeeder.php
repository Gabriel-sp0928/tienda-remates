<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductoSeeder extends Seeder
{
    public function run()
    {
        $tipos = DB::table('tipo_productos')->pluck('id','nombre');
      DB::table('productos')->insert([
        [
          'tipo_producto_id' => $tipos['Electrónica'] ?? 1,
          'nombre' => 'Audífonos Bluetooth Modelo X',
          'descripcion' => 'Audífonos inalámbricos con excelente sonido.',
          'precio_original' => 0,
          'precio_actual' => 25.00,
          'stock' => 30,
          'imagen' => null,
          'activo' => true,
          'created_at' => now(),
          'updated_at' => now()
        ],
        [
          'tipo_producto_id' => $tipos['Ropa'] ?? 2,
          'nombre' => 'Camiseta Remate',
          'descripcion' => 'Camiseta de algodón cómoda y duradera.',
          'precio_original' => 0,
          'precio_actual' => 12.00,
          'stock' => 60,
          'imagen' => null,
          'activo' => true,
          'created_at' => now(),
          'updated_at' => now()
        ],
        [
          'tipo_producto_id' => $tipos['Hogar'] ?? 3,
          'nombre' => 'Lampara de Mesa',
          'descripcion' => 'Lámpara decorativa para sala o dormitorio.',
          'precio_original' => 0,
          'precio_actual' => 18.50,
          'stock' => 25,
          'imagen' => null,
          'activo' => true,
          'created_at' => now(),
          'updated_at' => now()
        ],
        [
          'tipo_producto_id' => $tipos['Deportes'] ?? 4,
          'nombre' => 'Pelota de Fútbol',
          'descripcion' => 'Pelota tamaño oficial, resistente.',
          'precio_original' => 0,
          'precio_actual' => 22.00,
          'stock' => 40,
          'imagen' => null,
          'activo' => true,
          'created_at' => now(),
          'updated_at' => now()
        ],
        [
          'tipo_producto_id' => $tipos['Juguetes'] ?? 5,
          'nombre' => 'Set de Construcción',
          'descripcion' => 'Bloques para crear y jugar.',
          'precio_original' => 0,
          'precio_actual' => 30.00,
          'stock' => 15,
          'imagen' => null,
          'activo' => true,
          'created_at' => now(),
          'updated_at' => now()
        ],
        [
          'tipo_producto_id' => $tipos['Libros'] ?? 6,
          'nombre' => 'Novela: El Remate',
          'descripcion' => 'Una novela interesante para leer.',
          'precio_original' => 0,
          'precio_actual' => 9.99,
          'stock' => 100,
          'imagen' => null,
          'activo' => true,
          'created_at' => now(),
          'updated_at' => now()
        ],
        [
          'tipo_producto_id' => $tipos['Belleza'] ?? 7,
          'nombre' => 'Set de Cuidado Facial',
          'descripcion' => 'Productos para rutina de cuidado facial.',
          'precio_original' => 0,
          'precio_actual' => 20.00,
          'stock' => 35,
          'imagen' => null,
          'activo' => true,
          'created_at' => now(),
          'updated_at' => now()
        ],
        [
          'tipo_producto_id' => $tipos['Electrodomésticos'] ?? 8,
          'nombre' => 'Tostadora Compacta',
          'descripcion' => 'Tostadora 2 ranuras, diseño moderno.',
          'precio_original' => 0,
          'precio_actual' => 45.00,
          'stock' => 10,
          'imagen' => null,
          'activo' => true,
          'created_at' => now(),
          'updated_at' => now()
        ],
        [
          'tipo_producto_id' => $tipos['Accesorios'] ?? 9,
          'nombre' => 'Bolso Casual',
          'descripcion' => 'Bolso para uso diario.',
          'precio_original' => 0,
          'precio_actual' => 27.00,
          'stock' => 22,
          'imagen' => null,
          'activo' => true,
          'created_at' => now(),
          'updated_at' => now()
        ],
        [
          'tipo_producto_id' => $tipos['Alimentos'] ?? 10,
          'nombre' => 'Caja de Snacks',
          'descripcion' => 'Surtido de snacks para compartir.',
          'precio_original' => 0,
          'precio_actual' => 12.50,
          'stock' => 80,
          'imagen' => null,
          'activo' => true,
          'created_at' => now(),
          'updated_at' => now()
        ],
      ]);
    }
}
