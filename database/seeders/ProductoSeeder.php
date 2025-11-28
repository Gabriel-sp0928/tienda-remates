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
              'tipo_producto_id' => $tipos['Electrónica'],
              'nombre' => 'Audífonos Bluetooth Modelo X',
              'descripcion' => 'Audífonos inalámbricos, cancelación básica.',
              'precio_original' => 0,
              'precio_actual' => 15.00,
              'stock' => 20,
              'imagen' => null,
              'activo' => true,
              'created_at' => now(),
              'updated_at' => now()
            ],
            [
              'tipo_producto_id' => $tipos['Ropa'],
              'nombre' => 'Camiseta Remate',
              'descripcion' => 'Camiseta de algodón.',
              'precio_original' => 0,
              'precio_actual' => 8.50,
              'stock' => 50,
              'imagen' => null,
              'activo' => true,
              'created_at' => now(),
              'updated_at' => now()
            ],
        ]);
    }
}
