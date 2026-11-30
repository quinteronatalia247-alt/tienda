<?php

namespace Database\Seeders;

use App\Models\Producto;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $productos = [
            [
                'nombre' => 'Café de origen',
                'precio' => 18.50,
                'stock' => 24,
                'descripcion' => 'Tueste medio, notas a cacao y panela.',
            ],
            [
                'nombre' => 'Taza de cerámica',
                'precio' => 12.00,
                'stock' => 40,
                'descripcion' => 'Taza de 300 ml, esmalte mate.',
            ],
            [
                'nombre' => 'Cuaderno de lino',
                'precio' => 9.75,
                'stock' => 4,
                'descripcion' => '96 hojas rayadas, tapa dura.',
            ],
            [
                'nombre' => 'Bolso de lona',
                'precio' => 34.90,
                'stock' => 0,
                'descripcion' => 'Asas reforzadas y bolsillo interior.',
            ],
            [
                'nombre' => 'Vela de soya',
                'precio' => 15.25,
                'stock' => 18,
                'descripcion' => 'Aroma a cedro. Duración aproximada de 40 horas.',
            ],
            [
                'nombre' => 'Audífonos inalámbricos',
                'precio' => 79.99,
                'stock' => 11,
                'descripcion' => 'Cancelación de ruido y estuche de carga.',
            ],
        ];

        foreach ($productos as $producto) {
            Producto::query()->create($producto);
        }
    }
}
