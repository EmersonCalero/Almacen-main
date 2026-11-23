<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Administrador',
            'email' => 'admin@almacen.pe',
            'password' => 'Almacen2026',
        ]);

        $this->call([
            AlmacenSeeder::class,
            ProductoSeeder::class,
            Stock_AlmacenSeeder::class,
            ProveedorSeeder::class,
        ]);

        User::factory()->create([
            'name' => 'Administrador' ,
            'email' => 'admin@almacen.pe' ,
            'password' => 'Almacen2026',
        ]);
    }
}
