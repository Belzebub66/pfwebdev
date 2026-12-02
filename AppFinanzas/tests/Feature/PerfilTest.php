<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('el usuario puede cambiar su nombre y su moneda', function () {
    $usuario = User::factory()->create(['moneda' => 'MXN'])->fresh();

    $this->actingAs($usuario)->put('/perfil', [
        'name'   => 'Nombre Nuevo',
        'email'  => $usuario->email,
        'moneda' => 'USD',
    ])->assertRedirect(route('perfil.edit'));

    expect($usuario->fresh()->name)->toBe('Nombre Nuevo');
    expect($usuario->fresh()->moneda)->toBe('USD');
});

test('no se acepta una moneda fuera de MXN y USD', function () {
    $usuario = User::factory()->create()->fresh();

    $this->actingAs($usuario)->put('/perfil', [
        'name'   => $usuario->name,
        'email'  => $usuario->email,
        'moneda' => 'EUR',
    ])->assertSessionHasErrors('moneda');
});

test('el usuario puede cambiar su contraseña', function () {
    $usuario = User::factory()->create(['password' => 'clave-actual-1'])->fresh();

    $this->actingAs($usuario)->put('/perfil/password', [
        'password_actual'       => 'clave-actual-1',
        'password'              => 'clave-nueva-22',
        'password_confirmation' => 'clave-nueva-22',
    ])->assertRedirect(route('perfil.edit'));

    expect(Hash::check('clave-nueva-22', $usuario->fresh()->password))->toBeTrue();
});

test('el cambio de contraseña exige la contraseña actual correcta', function () {
    $usuario = User::factory()->create(['password' => 'clave-actual-1'])->fresh();

    $this->actingAs($usuario)->put('/perfil/password', [
        'password_actual'       => 'otra-clave',
        'password'              => 'clave-nueva-22',
        'password_confirmation' => 'clave-nueva-22',
    ])->assertSessionHasErrors('password_actual');
});
