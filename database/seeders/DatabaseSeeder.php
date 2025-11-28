<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Aquí llamamos a todos los seeders que crearán datos iniciales
        $this->call([
            UserSeeder::class,
            TipoProductoSeeder::class,
            ProductoSeeder::class,
        ]);
    }
}
