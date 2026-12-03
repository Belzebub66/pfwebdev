<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $ingresos = ['Salario', 'Ventas', 'Becas y apoyos', 'Otros ingresos'];
        $gastos = ['Alimentos', 'Transporte', 'Vivienda', 'Servicios', 'Salud', 'Educación', 'Entretenimiento', 'Ropa', 'Otros gastos'];

        foreach ($ingresos as $nombre) {
            Categoria::firstOrCreate(['nombre' => $nombre, 'tipo' => 'ingreso']);
        }
        foreach ($gastos as $nombre) {
            Categoria::firstOrCreate(['nombre' => $nombre, 'tipo' => 'gasto']);
        }
    }
}
