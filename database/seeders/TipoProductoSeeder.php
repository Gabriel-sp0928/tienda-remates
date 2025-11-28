<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TipoProductoSeeder extends Seeder
{
    public function run()
    {
        DB::table('tipo_productos')->insert([
            ['nombre'=>'Electrónica','descripcion'=>'Teléfonos, accesorios, etc.','created_at'=>now(),'updated_at'=>now()],
            ['nombre'=>'Ropa','descripcion'=>'Prendas','created_at'=>now(),'updated_at'=>now()],
            ['nombre'=>'Hogar','descripcion'=>'Muebles y artículos','created_at'=>now(),'updated_at'=>now()],
        ]);
    }
}