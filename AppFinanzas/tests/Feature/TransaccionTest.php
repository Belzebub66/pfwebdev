<?php

use App\Models\Categoria;
use App\Models\Transaccion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function usuarioConMovimiento(string $descripcion = 'Despensa', string $tipo = 'gasto', float $monto = 100): array
{
    $usuario = User::factory()->create()->fresh();
    $movimiento = $usuario->transacciones()->create([
        'tipo'        => $tipo,
        'monto'       => $monto,
        'fecha_hora'  => '2026-11-10 10:00:00',
        'descripcion' => $descripcion,
    ]);

    return [$usuario, $movimiento];
}

test('un invitado es enviado al login al abrir transacciones', function () {
    $this->get('/transacciones')->assertRedirect(route('login'));
});

test('un usuario puede registrar un gasto', function () {
    $usuario = User::factory()->create()->fresh();
    $categoria = Categoria::create(['nombre' => 'Alimentos', 'tipo' => 'gasto']);

    $this->actingAs($usuario)->post('/transacciones', [
        'tipo'         => 'gasto',
        'categoria_id' => $categoria->id,
        'monto'        => '250.50',
        'fecha_hora'   => '2026-11-15T12:30',
        'descripcion'  => 'Tacos',
    ])->assertRedirect(route('transacciones.index'));

    $guardado = $usuario->transacciones()->first();
    expect($guardado->descripcion)->toBe('Tacos');
    expect((float) $guardado->monto)->toBe(250.5);
    expect($guardado->user_id)->toBe($usuario->id);
});

test('no se acepta un monto en cero ni negativo', function () {
    $usuario = User::factory()->create()->fresh();

    foreach (['0', '-50'] as $monto) {
        $this->actingAs($usuario)->post('/transacciones', [
            'tipo' => 'gasto', 'monto' => $monto, 'fecha_hora' => '2026-11-15T12:30',
        ])->assertSessionHasErrors('monto');
    }
    expect($usuario->transacciones()->count())->toBe(0);
});

test('la categoría debe corresponder al tipo de movimiento', function () {
    $usuario = User::factory()->create()->fresh();
    $salario = Categoria::create(['nombre' => 'Salario', 'tipo' => 'ingreso']);

    $this->actingAs($usuario)->post('/transacciones', [
        'tipo' => 'gasto', 'categoria_id' => $salario->id, 'monto' => '10', 'fecha_hora' => '2026-11-15T12:30',
    ])->assertSessionHasErrors('categoria_id');
});

test('el usuario puede editar y borrar sus movimientos', function () {
    [$usuario, $mov] = usuarioConMovimiento('Original');

    $this->actingAs($usuario)->put(route('transacciones.update', $mov), [
        'tipo' => 'gasto', 'monto' => '300', 'fecha_hora' => '2026-11-11T09:00', 'descripcion' => 'Editado',
    ])->assertRedirect(route('transacciones.index'));
    expect($mov->fresh()->descripcion)->toBe('Editado');

    $this->actingAs($usuario)->delete(route('transacciones.destroy', $mov))
        ->assertRedirect(route('transacciones.index'));
    expect(Transaccion::count())->toBe(0);
});

test('un usuario no puede ver, editar ni borrar movimientos de otro', function () {
    [$ana, $movDeAna] = usuarioConMovimiento('Secreto de Ana');
    $beto = User::factory()->create()->fresh();

    $this->actingAs($beto)->get('/transacciones')->assertOk()->assertDontSee('Secreto de Ana');
    $this->actingAs($beto)->get(route('transacciones.edit', $movDeAna))->assertForbidden();
    $this->actingAs($beto)->put(route('transacciones.update', $movDeAna), [
        'tipo' => 'gasto', 'monto' => '1', 'fecha_hora' => '2026-11-11T09:00',
    ])->assertForbidden();
    $this->actingAs($beto)->delete(route('transacciones.destroy', $movDeAna))->assertForbidden();

    expect($movDeAna->fresh()->descripcion)->toBe('Secreto de Ana');
});

test('los filtros por tipo y fecha limitan el listado', function () {
    $usuario = User::factory()->create()->fresh();
    $usuario->transacciones()->create(['tipo' => 'ingreso', 'monto' => 900, 'fecha_hora' => '2026-10-05 10:00:00', 'descripcion' => 'Pago octubre']);
    $usuario->transacciones()->create(['tipo' => 'gasto', 'monto' => 50, 'fecha_hora' => '2026-11-05 10:00:00', 'descripcion' => 'Café noviembre']);

    $this->actingAs($usuario)->get('/transacciones?tipo=gasto')
        ->assertSee('Café noviembre')->assertDontSee('Pago octubre');

    $this->actingAs($usuario)->get('/transacciones?desde=2026-10-01&hasta=2026-10-31')
        ->assertSee('Pago octubre')->assertDontSee('Café noviembre');
});
