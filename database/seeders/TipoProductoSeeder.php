<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TipoProductoSeeder extends Seeder
{
    public function run()
    {
        DB::table('tipo_productos')->insertOrIgnore([
            ['nombre' => 'Electrónica', 'descripcion' => 'Teléfonos, accesorios, audio y más.', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Ropa', 'descripcion' => 'Camisetas, pantalones y accesorios.', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Hogar', 'descripcion' => 'Muebles, decoración y utilidades para el hogar.', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Deportes', 'descripcion' => 'Equipamiento y ropa deportiva.', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Juguetes', 'descripcion' => 'Juguetes y juegos para todas las edades.', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Libros', 'descripcion' => 'Libros, cómics y material de lectura.', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Belleza', 'descripcion' => 'Cosméticos y cuidado personal.', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Electrodomésticos', 'descripcion' => 'Pequeños electrodomésticos para el hogar.', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Accesorios', 'descripcion' => 'Accesorios y complementos variados.', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Alimentos', 'descripcion' => 'Productos alimenticios y snacks.', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}