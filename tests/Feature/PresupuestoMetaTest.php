<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Meta;
use App\Models\Presupueto;
use App\Models\Transaccion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PresupuestoMetaTest extends TestCase
{
    use RefreshDatabase;

    public function test_presupuesto_muestra_consumo_del_mes_y_no_permite_duplicar_categoria(): void
    {
        $usuario = $this->crearUsuario('presupuesto');
        $categoria = Categoria::create([
            'user_id' => $usuario->id,
            'nombre' => 'Comida',
            'tipo' => 'gasto',
        ]);
        $presupuesto = Presupueto::create([
            'user_id' => $usuario->id,
            'categoria_id' => $categoria->id,
            'mes' => '2026-12-01',
            'limite_mensual' => 100,
        ]);
        Transaccion::create([
            'user_id' => $usuario->id,
            'categoria_id' => $categoria->id,
            'tipo' => 'gasto',
            'monto' => 75,
            'descripcion' => 'Compra del mes',
            'fecha' => '2026-12-10',
        ]);
        Transaccion::create([
            'user_id' => $usuario->id,
            'categoria_id' => $categoria->id,
            'tipo' => 'gasto',
            'monto' => 30,
            'descripcion' => 'Otro mes',
            'fecha' => '2026-11-30',
        ]);
        $categoriaTransporte = Categoria::create([
            'user_id' => $usuario->id,
            'nombre' => 'Transporte',
            'tipo' => 'gasto',
        ]);
        Presupueto::create([
            'user_id' => $usuario->id,
            'categoria_id' => $categoriaTransporte->id,
            'mes' => '2026-12-01',
            'limite_mensual' => 50,
        ]);
        Transaccion::create([
            'user_id' => $usuario->id,
            'categoria_id' => $categoriaTransporte->id,
            'tipo' => 'gasto',
            'monto' => 45,
            'descripcion' => 'Pasajes del mes',
            'fecha' => '2026-12-15',
        ]);
        $categoriaSalud = Categoria::create([
            'user_id' => $usuario->id,
            'nombre' => 'Salud',
            'tipo' => 'gasto',
        ]);
        Presupueto::create([
            'user_id' => $usuario->id,
            'categoria_id' => $categoriaSalud->id,
            'mes' => '2026-12-01',
            'limite_mensual' => 100,
        ]);

        $this->actingAs($usuario)
            ->get(route('presupuestos.index', ['mes' => '2026-12']))
            ->assertOk()
            ->assertViewHas('presupuestos', function ($presupuestos) use ($presupuesto, $categoriaTransporte, $categoriaSalud): bool {
                $item = $presupuestos->firstWhere('id', $presupuesto->id);
                $transporte = $presupuestos->firstWhere('categoria_id', $categoriaTransporte->id);
                $salud = $presupuestos->firstWhere('categoria_id', $categoriaSalud->id);

                return $item->id === $presupuesto->id
                    && $item->consumido === 75.0
                    && $item->porcentaje_consumido === 75
                    && $item->color_progreso === '#eab308'
                    && $transporte->porcentaje_consumido === 90
                    && $transporte->color_progreso === '#dc2626'
                    && $salud->porcentaje_consumido === 0
                    && $salud->color_progreso === '#16a34a';
            });

        $this->actingAs($usuario)
            ->put(route('presupuestos.update', $presupuesto), [
                'categoria_id' => $categoria->id,
                'mes' => '2026-12',
                'limite_mensual' => 120,
            ])
            ->assertRedirect(route('presupuestos.index', ['mes' => '2026-12']));

        $this->actingAs($usuario)
            ->post(route('presupuestos.store'), [
                'categoria_id' => $categoria->id,
                'mes' => '2026-12',
                'limite_mensual' => 200,
            ])
            ->assertSessionHasErrors('categoria_id');

        $this->assertDatabaseCount('presupuestos', 3);
    }

    public function test_usuario_no_puede_modificar_presupuesto_ajeno(): void
    {
        $propietario = $this->crearUsuario('propietario-presupuesto');
        $otroUsuario = $this->crearUsuario('otro-presupuesto');
        $categoria = Categoria::create([
            'user_id' => $propietario->id,
            'nombre' => 'Renta',
            'tipo' => 'gasto',
        ]);
        $presupuesto = Presupueto::create([
            'user_id' => $propietario->id,
            'categoria_id' => $categoria->id,
            'mes' => '2026-12-01',
            'limite_mensual' => 500,
        ]);

        $this->actingAs($otroUsuario)
            ->put(route('presupuestos.update', $presupuesto), [
                'categoria_id' => $categoria->id,
                'mes' => '2026-12',
                'limite_mensual' => 1,
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('presupuestos', [
            'id' => $presupuesto->id,
            'limite_mensual' => 500,
        ]);
    }

    public function test_abonos_actualizan_el_capital_acumulado_y_protegen_la_meta(): void
    {
        $usuario = $this->crearUsuario('meta');
        $meta = Meta::create([
            'user_id' => $usuario->id,
            'nombre' => 'Viaje',
            'monto_objetivo' => 1000,
            'fecha_limite' => '2027-06-01',
        ]);

        $this->actingAs($usuario)
            ->post(route('metas.abonos.store', $meta), [
                'monto' => 250,
                'fecha' => '2026-12-01',
            ])
            ->assertRedirect(route('metas.index'));

        $this->actingAs($usuario)
            ->get(route('metas.index'))
            ->assertOk()
            ->assertViewHas('metas', function ($metas): bool {
                $meta = $metas->first();

                return $meta->capital_acumulado === 250.0
                    && $meta->progreso === 25
                    && $meta->progreso_barra === 25;
            });

        $otroUsuario = $this->crearUsuario('otro-meta');
        $this->actingAs($otroUsuario)
            ->post(route('metas.abonos.store', $meta), [
                'monto' => 100,
                'fecha' => '2026-12-02',
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('abonos_metas', 1);
    }

    private function crearUsuario(string $sufijo): User
    {
        return User::create([
            'name' => $sufijo,
            'email' => $sufijo.'@finanzapp.test',
            'password' => bcrypt('password123'),
        ]);
    }
}
