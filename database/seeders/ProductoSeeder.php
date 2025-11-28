<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductoSeeder extends Seeder
{
    public function run()
    {
        $tipos = DB::table('tipo_productos')->pluck('id','nombre');
      $productos = [
        ['tipo' => 'Electrónica', 'nombre' => 'Audífonos Bluetooth Modelo X', 'descripcion' => 'Audífonos inalámbricos con excelente sonido.', 'precio_actual' => 25.00, 'stock' => 30],
        ['tipo' => 'Ropa', 'nombre' => 'Camiseta Remate', 'descripcion' => 'Camiseta de algodón cómoda y duradera.', 'precio_actual' => 12.00, 'stock' => 60],
        ['tipo' => 'Hogar', 'nombre' => 'Lampara de Mesa', 'descripcion' => 'Lámpara decorativa para sala o dormitorio.', 'precio_actual' => 18.50, 'stock' => 25],
        ['tipo' => 'Deportes', 'nombre' => 'Pelota de Fútbol', 'descripcion' => 'Pelota tamaño oficial, resistente.', 'precio_actual' => 22.00, 'stock' => 40],
        ['tipo' => 'Juguetes', 'nombre' => 'Set de Construcción', 'descripcion' => 'Bloques para crear y jugar.', 'precio_actual' => 30.00, 'stock' => 15],
        ['tipo' => 'Libros', 'nombre' => 'Novela: El Remate', 'descripcion' => 'Una novela interesante para leer.', 'precio_actual' => 9.99, 'stock' => 100],
        ['tipo' => 'Belleza', 'nombre' => 'Set de Cuidado Facial', 'descripcion' => 'Productos para rutina de cuidado facial.', 'precio_actual' => 20.00, 'stock' => 35],
        ['tipo' => 'Electrodomésticos', 'nombre' => 'Tostadora Compacta', 'descripcion' => 'Tostadora 2 ranuras, diseño moderno.', 'precio_actual' => 45.00, 'stock' => 10],
        ['tipo' => 'Accesorios', 'nombre' => 'Bolso Casual', 'descripcion' => 'Bolso para uso diario.', 'precio_actual' => 27.00, 'stock' => 22],
        ['tipo' => 'Alimentos', 'nombre' => 'Caja de Snacks', 'descripcion' => 'Surtido de snacks para compartir.', 'precio_actual' => 12.50, 'stock' => 80],
      ];

      foreach ($productos as $p) {
        $tipoId = DB::table('tipo_productos')->where('nombre', $p['tipo'])->value('id');
        if (! $tipoId) {
          // create the tipo if missing
          $tipoId = DB::table('tipo_productos')->insertGetId(['nombre' => $p['tipo'], 'descripcion' => $p['tipo'], 'created_at' => now(), 'updated_at' => now()]);
        }

        DB::table('productos')->updateOrInsert(
          ['nombre' => $p['nombre']],
          [
            'tipo_producto_id' => $tipoId,
            'descripcion' => $p['descripcion'],
            'precio_original' => 0,
            'precio_actual' => $p['precio_actual'],
            'stock' => $p['stock'],
            'imagen' => null,
            'activo' => true,
            'updated_at' => now(),
            'created_at' => now(),
          ]
        );
      }
    }
}
