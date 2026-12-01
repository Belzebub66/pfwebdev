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
