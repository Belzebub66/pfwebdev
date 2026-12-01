<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Transaccion;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class FinanzAppSeeder extends Seeder
{
    public function run(): void
    {
        $usuario1 = User::firstOrCreate(
            ['email' => 'usuario1@finanzapp.test'],
            [
                'name' => 'Usuario Uno',
                'password' => Hash::make('password123'),
            ]
        );

        $usuario2 = User::firstOrCreate(
            ['email' => 'usuario2@finanzapp.test'],
            [
                'name' => 'Usuario Dos',
                'password' => Hash::make('password123'),
            ]
        );

        $catIngreso1 = Categoria::firstOrCreate(
            ['user_id' => $usuario1->id, 'nombre' => 'Salario', 'tipo' => 'ingreso']
        );

        $catGasto1 = Categoria::firstOrCreate(
            ['user_id' => $usuario1->id, 'nombre' => 'Comida', 'tipo' => 'gasto']
        );

        $catGasto2 = Categoria::firstOrCreate(
            ['user_id' => $usuario2->id, 'nombre' => 'Transporte', 'tipo' => 'gasto']
        );

        Transaccion::firstOrCreate(
            [
                'user_id' => $usuario1->id,
                'categoria_id' => $catIngreso1->id,
                'tipo' => 'ingreso',
                'monto' => 8500.00,
                'descripcion' => 'Pago quincenal',
                'fecha' => '2026-12-01',
            ]
        );

        Transaccion::firstOrCreate(
            [
                'user_id' => $usuario1->id,
                'categoria_id' => $catGasto1->id,
                'tipo' => 'gasto',
                'monto' => 180.50,
                'descripcion' => 'Despensa básica',
                'fecha' => '2026-12-01',
            ]
        );

        Transaccion::firstOrCreate(
            [
                'user_id' => $usuario2->id,
                'categoria_id' => $catGasto2->id,
                'tipo' => 'gasto',
                'monto' => 95.00,
                'descripcion' => 'Pasajes de la semana',
                'fecha' => '2026-12-01',
            ]
        );
    }
}