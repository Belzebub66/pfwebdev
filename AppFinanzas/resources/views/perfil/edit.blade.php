@extends('layouts.app')

@section('titulo', 'Mi perfil · FinanzApp')

@section('contenido')
    <h1 class="h3 mb-4">Mi perfil</h1>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header">Datos personales</div>
                <div class="card-body">
                    <form action="{{ route('perfil.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label">Nombre</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $usuario->name) }}" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Correo</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $usuario->email) }}" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="moneda" class="form-label">Moneda preferida</label>
                            <select id="moneda" name="moneda" class="form-select" required>
                                @foreach ($monedas as $moneda)
                                    <option value="{{ $moneda }}" {{ old('moneda', $usuario->moneda) === $moneda ? 'selected' : '' }}>{{ $moneda }}</option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary">Guardar cambios</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header">Cambiar contraseña</div>
                <div class="card-body">
                    <form action="{{ route('perfil.password') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="password_actual" class="form-label">Contraseña actual</label>
                            <input type="password" id="password_actual" name="password_actual" class="form-control" autocomplete="current-password" required>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Nueva contraseña</label>
                            <input type="password" id="password" name="password" class="form-control" autocomplete="new-password" required>
                            <div class="form-text">Mínimo 8 caracteres.</div>
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Confirmar nueva contraseña</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" autocomplete="new-password" required>
                        </div>

                        <button type="submit" class="btn btn-warning">Cambiar contraseña</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
