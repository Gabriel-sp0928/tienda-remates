<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        DB::table('users')->insert([
            'name' => 'Admin Remates',
            'email' => 'admin@remates.test',
            'password' => Hash::make('password123'),
            'role' => 1, // Administrador
            'created_at' => now(),
            'updated_at' => now()
        ]);

        DB::table('users')->insert([
            'name' => 'Cliente Ejemplo',
            'email' => 'cliente@remates.test',
            'password' => Hash::make('cliente123'),
            'role' => 0, // Usuario normal
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }
}
