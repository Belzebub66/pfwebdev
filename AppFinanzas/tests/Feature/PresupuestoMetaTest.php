<?php

use App\Models\Categoria;
use App\Models\Transaccion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('un invitado necesita iniciar sesión para consultar presupuestos y metas', function () {
    $this->get(route('presupuestos.index'))->assertRedirect(route('login'));
    $this->get(route('metas.index'))->assertRedirect(route('login'));
});

test('un usuario crea un presupuesto mensual único para una categoría de gasto', function () {
    $usuario = User::factory()->create();
    $alimentos = Categoria::create(['nombre' => 'Alimentos', 'tipo' => 'gasto']);
    $salario = Categoria::create(['nombre' => 'Sueldo', 'tipo' => 'ingreso']);

    $this->actingAs($usuario)->post(route('presupuestos.store'), [
        'categoria_id' => $alimentos->id,
        'mes' => '2026-12',
        'limite_mensual' => '1200.00',
    ])->assertRedirect(route('presupuestos.index', ['mes' => '2026-12']));

    $this->assertDatabaseHas('presupuestos', [
        'user_id' => $usuario->id,
        'categoria_id' => $alimentos->id,
        'mes' => '2026-12',
    ]);
    $presupuestoGuardado = $usuario->presupuestos()->firstOrFail();
    expect($presupuestoGuardado->mes)->toBe('2026-12');
    expect((float) $presupuestoGuardado->limite_mensual)->toBe(1200.0);

    $this->actingAs($usuario)->post(route('presupuestos.store'), [
        'categoria_id' => $alimentos->id,
        'mes' => '2026-12',
        'limite_mensual' => '1500.00',
    ])->assertSessionHasErrors([
        'mes' => 'Ya existe un presupuesto para esa categoría y mes.',
    ]);

    $this->actingAs($usuario)->post(route('presupuestos.store'), [
        'categoria_id' => $salario->id,
        'mes' => '2026-11',
        'limite_mensual' => '500.00',
    ])->assertSessionHasErrors('categoria_id');

    $this->actingAs($usuario)->post(route('presupuestos.store'), [
        'categoria_id' => $alimentos->id,
        'mes' => '2026-11',
        'limite_mensual' => '1300.00',
    ])->assertRedirect(route('presupuestos.index', ['mes' => '2026-11']));

    $otroUsuario = User::factory()->create();
    $this->actingAs($otroUsuario)->post(route('presupuestos.store'), [
        'categoria_id' => $alimentos->id,
        'mes' => '2026-12',
        'limite_mensual' => '900.00',
    ])->assertRedirect(route('presupuestos.index', ['mes' => '2026-12']));

    $this->assertDatabaseCount('presupuestos', 3);
});

test('el consumo del presupuesto usa gastos del mes y muestra los tres colores de alerta', function () {
    $usuario = User::factory()->create();
    $otroUsuario = User::factory()->create();
    $comidas = Categoria::create(['nombre' => 'Alimentos', 'tipo' => 'gasto']);
    $transporte = Categoria::create(['nombre' => 'Transporte', 'tipo' => 'gasto']);
    $salud = Categoria::create(['nombre' => 'Salud', 'tipo' => 'gasto']);

    $presupuestoVerde = $usuario->presupuestos()->create([
        'categoria_id' => $comidas->id,
        'mes' => '2026-12',
        'limite_mensual' => 100,
    ]);
    $presupuestoAmarillo = $usuario->presupuestos()->create([
        'categoria_id' => $transporte->id,
        'mes' => '2026-12',
        'limite_mensual' => 100,
    ]);
    $presupuestoRojo = $usuario->presupuestos()->create([
        'categoria_id' => $salud->id,
        'mes' => '2026-12',
        'limite_mensual' => 100,
    ]);

    $usuario->transacciones()->create([
        'categoria_id' => $comidas->id,
        'tipo' => Transaccion::GASTO,
        'monto' => 69,
        'fecha_hora' => '2026-12-12 12:00:00',
    ]);
    $usuario->transacciones()->create([
        'categoria_id' => $transporte->id,
        'tipo' => Transaccion::GASTO,
        'monto' => 70,
        'fecha_hora' => '2026-12-12 12:00:00',
    ]);
    $usuario->transacciones()->create([
        'categoria_id' => $salud->id,
        'tipo' => Transaccion::GASTO,
        'monto' => 90,
        'fecha_hora' => '2026-12-12 12:00:00',
    ]);
    $usuario->transacciones()->create([
        'categoria_id' => $comidas->id,
        'tipo' => Transaccion::INGRESO,
        'monto' => 500,
        'fecha_hora' => '2026-12-14 12:00:00',
    ]);
    $usuario->transacciones()->create([
        'categoria_id' => $comidas->id,
        'tipo' => Transaccion::GASTO,
        'monto' => 900,
        'fecha_hora' => '2026-11-30 12:00:00',
    ]);
    $otroUsuario->transacciones()->create([
        'categoria_id' => $comidas->id,
        'tipo' => Transaccion::GASTO,
        'monto' => 900,
        'fecha_hora' => '2026-12-14 12:00:00',
    ]);

    $this->actingAs($usuario)
        ->get(route('presupuestos.index', ['mes' => '2026-12']))
        ->assertOk()
        ->assertViewHas('presupuestos', function ($presupuestos) use (
            $presupuestoVerde,
            $presupuestoAmarillo,
            $presupuestoRojo
        ): bool {
            $verde = $presupuestos->firstWhere('id', $presupuestoVerde->id);
            $amarillo = $presupuestos->firstWhere('id', $presupuestoAmarillo->id);
            $rojo = $presupuestos->firstWhere('id', $presupuestoRojo->id);

            return $verde->consumido === 69.0
                && $verde->porcentaje_consumido === 69
                && $verde->color_alerta === 'success'
                && $amarillo->porcentaje_consumido === 70
                && $amarillo->color_alerta === 'warning'
                && $rojo->porcentaje_consumido === 90
                && $rojo->color_alerta === 'danger';
        });
});

test('un usuario no puede actualizar ni eliminar un presupuesto ajeno', function () {
    $propietario = User::factory()->create();
    $otroUsuario = User::factory()->create();
    $categoria = Categoria::create(['nombre' => 'Vivienda', 'tipo' => 'gasto']);
    $presupuesto = $propietario->presupuestos()->create([
        'categoria_id' => $categoria->id,
        'mes' => '2026-12-01',
        'limite_mensual' => 500,
    ]);

    $this->actingAs($otroUsuario)->put(route('presupuestos.update', $presupuesto), [
        'categoria_id' => $categoria->id,
        'mes' => '2026-12',
        'limite_mensual' => 1,
    ])->assertForbidden();

    $this->actingAs($otroUsuario)
        ->delete(route('presupuestos.destroy', $presupuesto))
        ->assertForbidden();

    $this->assertDatabaseHas('presupuestos', [
        'id' => $presupuesto->id,
        'limite_mensual' => '500.00',
    ]);
});

test('un usuario crea una meta y los abonos actualizan el capital y el progreso', function () {
    $usuario = User::factory()->create();

    $this->actingAs($usuario)->post(route('metas.store'), [
        'nombre' => 'Viaje',
        'monto_objetivo' => '1000.00',
        'fecha_limite' => '2027-06-01',
    ])->assertRedirect(route('metas.index'));

    $meta = $usuario->metas()->firstOrFail();

    $this->actingAs($usuario)->post(route('metas.abonos.store', $meta), [
        'monto' => '250.00',
        'fecha_hora' => '2026-12-05T10:00',
    ])->assertRedirect(route('metas.index'));

    $this->assertDatabaseHas('abonos_metas', [
        'meta_id' => $meta->id,
        'monto' => '250.00',
    ]);

    $this->actingAs($usuario)
        ->get(route('metas.index'))
        ->assertOk()
        ->assertViewHas('metas', function ($metas) use ($meta): bool {
            $metaVista = $metas->firstWhere('id', $meta->id);

            return $metaVista->capital_acumulado === 250.0
                && $metaVista->progreso === 25
                && $metaVista->progreso_barra === 25;
        });

    $this->actingAs($usuario)->post(route('metas.abonos.store', $meta), [
        'monto' => 0,
        'fecha_hora' => '2026-12-05T10:00',
    ])->assertSessionHasErrors('monto');

    $this->assertDatabaseCount('abonos_metas', 1);
});

test('un usuario no puede modificar metas ni registrar abonos de otra persona', function () {
    $propietario = User::factory()->create();
    $otroUsuario = User::factory()->create();
    $meta = $propietario->metas()->create([
        'nombre' => 'Fondo',
        'monto_objetivo' => 1000,
        'fecha_limite' => '2027-06-01',
    ]);

    $this->actingAs($otroUsuario)->put(route('metas.update', $meta), [
        'nombre' => 'Meta ajena',
        'monto_objetivo' => 2000,
        'fecha_limite' => '2027-07-01',
    ])->assertForbidden();

    $this->actingAs($otroUsuario)->post(route('metas.abonos.store', $meta), [
        'monto' => 250,
        'fecha_hora' => '2026-12-05T10:00',
    ])->assertForbidden();

    $this->assertDatabaseHas('metas', [
        'id' => $meta->id,
        'nombre' => 'Fondo',
        'monto_objetivo' => '1000.00',
    ]);
    $this->assertDatabaseCount('abonos_metas', 0);
});
