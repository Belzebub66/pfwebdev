<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sesión · FinanzApp</title>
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
            --bank-muted: #64748b;
        }

        body {
            background-color: var(--bank-bg);
            color: var(--bank-text);
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 1.5rem 0;
        }

        .auth-wrapper {
            width: 100%;
            max-width: 440px;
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

        .form-control {
            border-radius: 10px;
            border-color: #cbd5e1;
            padding: 0.6rem 0.85rem;
        }

        .form-control:focus {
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
                <div class="small text-secondary mt-1">Banca digital y control de finanzas personales</div>
            </div>

            <div class="auth-card">
                <div class="auth-card-top">
                    <h1 class="h5 fw-bold mb-0">Iniciar sesión</h1>
                    <div class="small" style="color: rgba(255, 255, 255, 0.75);">Ingresa tus credenciales para continuar</div>
                </div>

                <div class="p-4">
                    @if (session('success'))
                        <div class="alert alert-success rounded-3 py-2 small">{{ session('success') }}</div>
                    @endif

                    <form action="{{ route('login.post') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Correo electrónico</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                   class="form-control" autocomplete="email" autofocus required>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Contraseña</label>
                            <input type="password" id="password" name="password"
                                   class="form-control" autocomplete="current-password" required>
                        </div>

                        <div class="form-check mb-4">
                            <input type="checkbox" class="form-check-input" id="recordar" name="recordar" value="1">
                            <label class="form-check-label small text-secondary" for="recordar">
                                Mantener la sesión iniciada
                            </label>
                        </div>

                        <button type="submit" class="btn btn-bank-primary w-100">Entrar</button>
                    </form>

                    @if ($errors->any())
                        <div class="alert alert-danger rounded-3 mt-3 mb-0 py-2 small">{{ $errors->first() }}</div>
                    @endif

                    <p class="text-center text-secondary small mt-4 mb-0">
                        ¿No tienes cuenta? <a href="{{ route('registro') }}" class="fw-semibold text-decoration-none">Regístrate</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

</body>
</html>