<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credenciales = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required'    => 'Escriba su correo.',
            'email.email'       => 'El correo no es válido.',
            'password.required' => 'Escriba su contraseña.',
        ]);

        if (Auth::attempt($credenciales, $request->boolean('recordar'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('inicio'));
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Correo o contraseña incorrectos.']);
    }

    public function showRegistro(): View
    {
        return view('auth.registro', ['monedas' => User::MONEDAS]);
    }

    public function registro(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'moneda'   => 'required|in:' . implode(',', User::MONEDAS),
        ], [
            'name.required'      => 'Escriba su nombre.',
            'email.required'     => 'Escriba su correo.',
            'email.email'        => 'El correo no es válido.',
            'email.unique'       => 'Ese correo ya está registrado.',
            'password.required'  => 'Escriba una contraseña.',
            'password.min'       => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'moneda.required'    => 'Elija su moneda.',
            'moneda.in'          => 'La moneda debe ser MXN o USD.',
        ]);

        // La contraseña se encripta sola (cast "hashed" del modelo User)
        $usuario = User::create($datos);

        Auth::login($usuario);
        $request->session()->regenerate();

        return redirect()->route('inicio')->with('success', '¡Cuenta creada! Bienvenido, ' . $usuario->name . '.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
