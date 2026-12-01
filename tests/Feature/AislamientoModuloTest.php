<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Transaccion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AislamientoModuloTest extends TestCase
{
    use RefreshDatabase;

    public function test_usuario_solo_puede_ver_y_editar_sus_propias_categorias_y_transacciones(): void
    {
        $usuario1 = User::create([
            'name' => 'Usuario Uno',
            'email' => 'u1@finanzapp.test',
            'password' => bcrypt('password123'),
        ]);

        $usuario2 = User::create([
            'name' => 'Usuario Dos',
            'email' => 'u2@finanzapp.test',
            'password' => bcrypt('password123'),
        ]);

        $categoriaU1 = Categoria::create([
            'user_id' => $usuario1->id,
            'nombre' => 'Salario',
            'tipo' => 'ingreso',
        ]);

        $categoriaU2 = Categoria::create([
            'user_id' => $usuario2->id,
            'nombre' => 'Transporte',
            'tipo' => 'gasto',
        ]);

        $transaccionU1 = Transaccion::create([
            'user_id' => $usuario1->id,
            'categoria_id' => $categoriaU1->id,
            'tipo' => 'ingreso',
            'monto' => 5000.00,
            'descripcion' => 'Pago base',
            'fecha' => '2026-12-01',
        ]);

        $transaccionU2 = Transaccion::create([
            'user_id' => $usuario2->id,
            'categoria_id' => $categoriaU2->id,
            'tipo' => 'gasto',
            'monto' => 120.00,
            'descripcion' => 'Camión',
            'fecha' => '2026-12-01',
        ]);

        // Caso positivo: el dueño sí puede ver y actualizar lo suyo
        $this->assertTrue($usuario1->can('view', $categoriaU1));
        $this->assertTrue($usuario1->can('update', $categoriaU1));
        $this->assertTrue($usuario1->can('view', $transaccionU1));
        $this->assertTrue($usuario1->can('update', $transaccionU1));

        // Caso de aislamiento: no puede ver ni actualizar lo de otro usuario
        $this->assertFalse($usuario1->can('view', $categoriaU2));
        $this->assertFalse($usuario1->can('update', $categoriaU2));
        $this->assertFalse($usuario1->can('view', $transaccionU2));
        $this->assertFalse($usuario1->can('update', $transaccionU2));
    }
}