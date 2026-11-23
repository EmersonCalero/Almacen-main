<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Producto;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $productos = [
            ['codigo' => 'PRD-A', 'nombre' => 'Producto A', 'descripcion' => 'Descripción del Producto A', 'precio' => 10.99],
            ['codigo' => 'PRD-B', 'nombre' => 'Producto B', 'descripcion' => 'Descripción del Producto B', 'precio' => 15.49],
            ['codigo' => 'PRD-C', 'nombre' => 'Producto C', 'descripcion' => 'Descripción del Producto C', 'precio' => 7.99],
            ['codigo' => 'PRD-D', 'nombre' => 'Producto D', 'descripcion' => 'Descripción del Producto D', 'precio' => 12.75],
            ['codigo' => 'PRD-E', 'nombre' => 'Producto E', 'descripcion' => 'Descripción del Producto E', 'precio' => 9.50],
        ];

        foreach ($productos as $producto) {
            Producto::create($producto);
        }
    }
}