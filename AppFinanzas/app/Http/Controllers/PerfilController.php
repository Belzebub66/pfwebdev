<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PerfilController extends Controller
{
    public function edit(Request $request): View
    {
        return view('perfil.edit', [
            'usuario' => $request->user(),
            'monedas' => User::MONEDAS,
        ]);
    }

    // Datos personales y moneda preferida
    public function update(Request $request): RedirectResponse
    {
        $usuario = $request->user();

        $datos = $request->validate([
            'name'   => 'required|string|max:100',
            'email'  => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($usuario->id)],
            'moneda' => 'required|in:' . implode(',', User::MONEDAS),
        ], [
            'name.required'  => 'Escriba su nombre.',
            'email.required' => 'Escriba su correo.',
            'email.email'    => 'El correo no es válido.',
            'email.unique'   => 'Ese correo ya lo usa otra cuenta.',
            'moneda.in'      => 'La moneda debe ser MXN o USD.',
        ]);

        $usuario->update($datos);

        return redirect()->route('perfil.edit')->with('success', 'Perfil actualizado correctamente.');
    }

    // Cambio de contraseña
    public function password(Request $request): RedirectResponse
    {
        $request->validate([
            'password_actual' => 'required|current_password',
            'password'        => 'required|string|min:8|confirmed',
        ], [
            'password_actual.required'         => 'Escriba su contraseña actual.',
            'password_actual.current_password' => 'La contraseña actual no es correcta.',
            'password.required'                => 'Escriba la nueva contraseña.',
            'password.min'                     => 'La nueva contraseña debe tener al menos 8 caracteres.',
            'password.confirmed'               => 'Las contraseñas nuevas no coinciden.',
        ]);

        $request->user()->update(['password' => $request->input('password')]);

        return redirect()->route('perfil.edit')->with('success', 'Contraseña cambiada correctamente.');
    }
}
