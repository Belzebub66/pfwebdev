<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sesión · FinanzApp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container" style="max-width: 440px; margin-top: 12vh;">
        <h2 class="text-center mb-4">FinanzApp</h2>

        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h5 class="card-title mb-3">Iniciar sesión</h5>

                @if (session('success'))
                    <div class="alert alert-success py-2">{{ session('success') }}</div>
                @endif

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">Correo:</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                               class="form-control" autocomplete="email" autofocus required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Contraseña:</label>
                        <input type="password" id="password" name="password"
                               class="form-control" autocomplete="current-password" required>
                    </div>

                    <div class="form-check mb-3">
                        <input type="checkbox" class="form-check-input" id="recordar" name="recordar" value="1">
                        <label class="form-check-label" for="recordar">Mantener la sesión iniciada</label>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Entrar</button>
                </form>

                @if ($errors->any())
                    <div class="alert alert-danger mt-3 mb-0 py-2">{{ $errors->first() }}</div>
                @endif

                <p class="text-center mt-3 mb-0">
                    ¿No tienes cuenta? <a href="{{ route('registro') }}">Regístrate</a>
                </p>
            </div>
        </div>
    </div>

</body>
</html>
