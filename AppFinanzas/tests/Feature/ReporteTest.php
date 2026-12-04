<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('un invitado no puede ver los reportes', function () {
    $this->get('/reportes')->assertRedirect(route('login'));
});

test('un usuario con sesión ve la pantalla de reportes', function () {
    $usuario = User::factory()->create()->fresh();

    $this->actingAs($usuario)->get('/reportes')->assertOk()->assertSee('Reportes');
});

test('el filtro de mes rechaza un formato inválido', function () {
    $usuario = User::factory()->create()->fresh();

    $this->actingAs($usuario)->get('/reportes?mes=hoy')->assertSessionHasErrors('mes');
});

test('el reporte suma los gastos del mes del usuario', function () {
    $usuario = User::factory()->create()->fresh();
    $usuario->transacciones()->create(['tipo' => 'ingreso', 'monto' => 2000, 'fecha_hora' => '2026-11-03 10:00:00']);
    $usuario->transacciones()->create(['tipo' => 'gasto', 'monto' => 450, 'fecha_hora' => '2026-11-04 10:00:00']);
    $usuario->transacciones()->create(['tipo' => 'gasto', 'monto' => 999, 'fecha_hora' => '2026-10-04 10:00:00']); // otro mes

    $this->actingAs($usuario)->get('/reportes?mes=2026-11')
        ->assertOk()
        ->assertSee('$2,000.00 MXN')
        ->assertSee('$450.00 MXN')
        ->assertSee('$1,550.00 MXN');
});

test('el reporte no cuenta los movimientos de otro usuario', function () {
    $ana = User::factory()->create()->fresh();
    $ana->transacciones()->create(['tipo' => 'gasto', 'monto' => 777, 'fecha_hora' => '2026-11-04 10:00:00']);
    $beto = User::factory()->create()->fresh();

    $this->actingAs($beto)->get('/reportes?mes=2026-11')->assertOk()->assertDontSee('$777.00 MXN');
});
