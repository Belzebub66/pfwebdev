<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('la pantalla de login se muestra', function () {
    $this->get('/login')->assertOk()->assertSee('Iniciar sesión');
});

test('un invitado es enviado al login al abrir el inicio', function () {
    $this->get('/')->assertRedirect(route('login'));
});

test('un usuario puede registrarse y queda con sesión iniciada', function () {
    $this->post('/registro', [
        'name'                  => 'Ana Pérez',
        'email'                 => 'ana@example.com',
        'password'              => 'secreto123',
        'password_confirmation' => 'secreto123',
        'moneda'                => 'USD',
    ])->assertRedirect(route('inicio'));

    $this->assertAuthenticated();
    expect(User::where('email', 'ana@example.com')->first()->moneda)->toBe('USD');
});

test('el registro rechaza un correo repetido', function () {
    User::factory()->create(['email' => 'ana@example.com']);

    $this->post('/registro', [
        'name'                  => 'Otra Ana',
        'email'                 => 'ana@example.com',
        'password'              => 'secreto123',
        'password_confirmation' => 'secreto123',
        'moneda'                => 'MXN',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('un usuario puede iniciar sesión con sus credenciales', function () {
    $usuario = User::factory()->create(['email' => 'beto@example.com', 'password' => 'secreto123']);

    $this->post('/login', ['email' => 'beto@example.com', 'password' => 'secreto123'])
        ->assertRedirect(route('inicio'));

    $this->assertAuthenticatedAs($usuario);
});

test('el login con contraseña incorrecta falla', function () {
    User::factory()->create(['email' => 'beto@example.com', 'password' => 'secreto123']);

    $this->post('/login', ['email' => 'beto@example.com', 'password' => 'equivocada'])
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('al cerrar sesión se regresa al login', function () {
    $usuario = User::factory()->create()->fresh();

    $this->actingAs($usuario)->post('/logout')->assertRedirect(route('login'));

    $this->assertGuest();
});

test('las páginas privadas no se guardan en caché del navegador', function () {
    $usuario = User::factory()->create()->fresh();

    $respuesta = $this->actingAs($usuario)->get('/')->assertOk();

    expect($respuesta->headers->get('Cache-Control'))->toContain('no-store');
});
