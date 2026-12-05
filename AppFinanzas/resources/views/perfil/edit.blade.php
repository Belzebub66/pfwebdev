@extends('layouts.app')

@section('titulo', 'Mi perfil · FinanzApp')

@push('styles')
<style>
    .profile-banner {
        background: linear-gradient(135deg, #072146 0%, #0d3b75 100%);
        color: #ffffff;
        border: none;
        border-radius: 18px;
        box-shadow: 0 10px 24px rgba(7, 33, 70, 0.16);
    }

    .profile-avatar {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.25);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        font-weight: 800;
        color: #ffffff;
        flex-shrink: 0;
    }

    .profile-section-head {
        background-color: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 1rem 1.35rem;
    }

    .profile-card .form-label {
        font-weight: 600;
        font-size: 0.86rem;
        color: #334155;
    }

    .profile-card .form-control,
    .profile-card .form-select {
        border-radius: 10px;
        border-color: #cbd5e1;
        padding: 0.58rem 0.85rem;
    }

    .profile-card .form-control:focus,
    .profile-card .form-select:focus {
        border-color: #0066cc;
        box-shadow: 0 0 0 3px rgba(0, 102, 204, 0.14);
    }
</style>
@endpush

@section('contenido')
    <div class="profile-banner p-4 mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="profile-avatar">
                {{ strtoupper(mb_substr($usuario->name, 0, 1)) }}
            </div>
            <div>
                <div class="text-uppercase small fw-semibold" style="color: #93c5fd; letter-spacing: 0.06em;">
                    Configuración de cuenta
                </div>
                <h1 class="h4 fw-bold mb-0 text-white">{{ $usuario->name }}</h1>
                <div class="small" style="color: rgba(255, 255, 255, 0.78);">
                    {{ $usuario->email }} · Moneda activa: <strong>{{ $usuario->moneda }}</strong>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="bank-card profile-card h-100 overflow-hidden">
                <div class="profile-section-head">
                    <h2 class="h6 fw-bold mb-0">Datos personales</h2>
                    <div class="small text-muted">Actualiza tu nombre, correo o moneda preferida</div>
                </div>
                <div class="p-4">
                    <form action="{{ route('perfil.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label">Nombre</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $usuario->name) }}"
                                   class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Correo electrónico</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $usuario->email) }}"
                                   class="form-control" required>
                        </div>

                        <div class="mb-4">
                            <label for="moneda" class="form-label">Moneda preferida</label>
                            <select id="moneda" name="moneda" class="form-select" required>
                                @foreach ($monedas as $moneda)
                                    <option value="{{ $moneda }}" {{ old('moneda', $usuario->moneda) === $moneda ? 'selected' : '' }}>
                                        {{ $moneda }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary fw-semibold px-4 py-2 rounded-3">
                            Guardar cambios
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="bank-card profile-card h-100 overflow-hidden">
                <div class="profile-section-head">
                    <h2 class="h6 fw-bold mb-0">Cambiar contraseña</h2>
                    <div class="small text-muted">Protege tu acceso con una contraseña segura</div>
                </div>
                <div class="p-4">
                    <form action="{{ route('perfil.password') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="password_actual" class="form-label">Contraseña actual</label>
                            <input type="password" id="password_actual" name="password_actual"
                                   class="form-control" autocomplete="current-password" required>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Nueva contraseña</label>
                            <input type="password" id="password" name="password"
                                   class="form-control" autocomplete="new-password" required>
                            <div class="form-text">Mínimo 8 caracteres.</div>
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label">Confirmar nueva contraseña</label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                   class="form-control" autocomplete="new-password" required>
                        </div>

                        <button type="submit" class="btn btn-warning fw-semibold px-4 py-2 rounded-3">
                            Cambiar contraseña
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection