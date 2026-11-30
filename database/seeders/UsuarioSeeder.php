<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@almacen.test'],
            ['name' => 'Administrador', 'password' => 'password', 'rol' => 'admin']);

        User::updateOrCreate(['email' => 'almacenero@almacen.test'],
            ['name' => 'Almacenero', 'password' => 'password', 'rol' => 'almacenero']);
    }
}