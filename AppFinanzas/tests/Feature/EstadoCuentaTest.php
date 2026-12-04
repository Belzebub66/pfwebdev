<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function usuarioConHistorial(): User
{
    $usuario = User::factory()->create()->fresh();
    // Antes del periodo (octubre): +500 → saldo inicial de noviembre
    $usuario->transacciones()->create(['tipo' => 'ingreso', 'monto' => 500, 'fecha_hora' => '2026-10-20 10:00:00', 'descripcion' => 'Ahorro previo']);
    // Dentro de noviembre
    $usuario->transacciones()->create(['tipo' => 'ingreso', 'monto' => 1000, 'fecha_hora' => '2026-11-05 10:00:00', 'descripcion' => 'Nómina noviembre']);
    $usuario->transacciones()->create(['tipo' => 'gasto', 'monto' => 300, 'fecha_hora' => '2026-11-10 10:00:00', 'descripcion' => 'Renta parcial']);

    return $usuario;
}

test('un invitado no puede ver el estado de cuenta', function () {
    $this->get('/estado-de-cuenta')->assertRedirect(route('login'));
});

test('el estado de cuenta calcula saldo inicial, cargos, abonos y saldo final', function () {
    $usuario = usuarioConHistorial();

    $this->actingAs($usuario)->get('/estado-de-cuenta?desde=2026-11-01&hasta=2026-11-30')
        ->assertOk()
        ->assertSee('$500.00 MXN')     // saldo inicial
        ->assertSee('$1,000.00 MXN')   // abonos
        ->assertSee('$300.00 MXN')     // cargos
        ->assertSee('$1,200.00 MXN');  // saldo final = 500 + 1000 - 300
});

test('el estado de cuenta no mezcla movimientos de otros usuarios', function () {
    $ana = usuarioConHistorial();
    $beto = User::factory()->create()->fresh();

    $this->actingAs($beto)->get('/estado-de-cuenta?desde=2026-11-01&hasta=2026-11-30')
        ->assertOk()
        ->assertDontSee('Nómina noviembre')
        ->assertDontSee('$1,200.00 MXN');
});

test('el rango de fechas no puede estar invertido', function () {
    $usuario = User::factory()->create()->fresh();

    $this->actingAs($usuario)->get('/estado-de-cuenta?desde=2026-11-30&hasta=2026-11-01')
        ->assertSessionHasErrors('hasta');
});

test('el estado de cuenta se puede descargar en CSV', function () {
    $usuario = usuarioConHistorial();

    $respuesta = $this->actingAs($usuario)->get('/estado-de-cuenta/exportar?desde=2026-11-01&hasta=2026-11-30')
        ->assertOk();

    expect($respuesta->headers->get('Content-Type'))->toContain('text/csv');
    $contenido = $respuesta->streamedContent();
    expect($contenido)->toContain('Saldo inicial')
        ->toContain('Nómina noviembre')
        ->toContain('1200.00');
});

test('el seeder de demostración crea un usuario con movimientos y no duplica al repetirse', function () {
    $this->seed(\Database\Seeders\DemoFinanzasSeeder::class);

    $demo = User::where('email', 'demo@finanzapp.test')->first();
    $total = $demo->transacciones()->count();
    expect($total)->toBeGreaterThan(20);

    $this->seed(\Database\Seeders\DemoFinanzasSeeder::class);
    expect($demo->transacciones()->count())->toBe($total);
});
