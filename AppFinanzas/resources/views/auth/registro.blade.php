<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Crear cuenta · FinanzApp</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --bank-navy: #072146;
            --bank-navy-dark: #04152e;
            --bank-blue: #0066cc;
            --bank-bg: #f3f6fa;
            --bank-border: #e2e8f0;
            --bank-text: #0f172a;
        }

        body {
            background-color: var(--bank-bg);
            color: var(--bank-text);
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            min-height: 100vh;
            padding: 2rem 0;
        }

        .auth-wrapper {
            width: 100%;
            max-width: 470px;
            margin: 0 auto;
        }

        .auth-brand {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            font-weight: 800;
            font-size: 1.45rem;
            letter-spacing: -0.02em;
            color: var(--bank-navy);
        }

        .auth-brand-mark {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            background: linear-gradient(135deg, var(--bank-navy) 0%, var(--bank-blue) 100%);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            font-weight: 800;
            box-shadow: 0 6px 16px rgba(7, 33, 70, 0.2);
        }

        .auth-card {
            background: #ffffff;
            border: 1px solid var(--bank-border);
            border-radius: 18px;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.06);
            overflow: hidden;
        }

        .auth-card-top {
            background: linear-gradient(90deg, var(--bank-navy-dark) 0%, var(--bank-navy) 100%);
            border-bottom: 3px solid var(--bank-blue);
            padding: 1.15rem 1.5rem;
            color: #ffffff;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.86rem;
            color: #334155;
        }

        .form-control, .form-select {
            border-radius: 10px;
            border-color: #cbd5e1;
            padding: 0.6rem 0.85rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--bank-blue);
            box-shadow: 0 0 0 3px rgba(0, 102, 204, 0.14);
        }

        .btn-bank-primary {
            background: linear-gradient(135deg, var(--bank-navy) 0%, var(--bank-blue) 100%);
            border: none;
            border-radius: 10px;
            padding: 0.68rem 1rem;
            font-weight: 700;
            color: #ffffff;
        }

        .btn-bank-primary:hover {
            opacity: 0.96;
            color: #ffffff;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="auth-wrapper">
            <div class="text-center mb-3">
                <div class="auth-brand">
                    <span class="auth-brand-mark">F</span>
                    <span>FinanzApp</span>
                </div>
                <div class="small text-secondary mt-1">Crea tu cuenta y elige tu moneda principal</div>
            </div>

            <div class="auth-card">
                <div class="auth-card-top">
                    <h1 class="h5 fw-bold mb-0">Crear cuenta</h1>
                    <div class="small" style="color: rgba(255, 255, 255, 0.75);">Completa tus datos para comenzar</div>
                </div>

                <div class="p-4">
                    @if ($errors->any())
                        <div class="alert alert-danger rounded-3 py-2 small">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('registro.post') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">Nombre completo</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}"
                                   class="form-control" required autofocus>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Correo electrónico</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                   class="form-control" autocomplete="email" required>
                        </div>

                        <div class="mb-3">
                            <label for="moneda" class="form-label">Moneda preferida</label>
                            <select id="moneda" name="moneda" class="form-select" required>
                                @foreach ($monedas as $moneda)
                                    <option value="{{ $moneda }}" {{ old('moneda', 'MXN') === $moneda ? 'selected' : '' }}>
                                        {{ $moneda }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Contraseña</label>
                            <input type="password" id="password" name="password" class="form-control"
                                   autocomplete="new-password" required>
                            <div class="form-text">Mínimo 8 caracteres.</div>
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label">Confirmar contraseña</label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                   class="form-control" autocomplete="new-password" required>
                        </div>

                        <button type="submit" class="btn btn-bank-primary w-100">Registrarme</button>
                    </form>

                    <p class="text-center text-secondary small mt-4 mb-0">
                        ¿Ya tienes cuenta? <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">Inicia sesión</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

</body>
</html>