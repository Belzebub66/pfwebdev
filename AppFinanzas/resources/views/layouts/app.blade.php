<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'FinanzApp') · Banca Digital</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --bank-navy: #072146;
            --bank-navy-dark: #04152e;
            --bank-blue: #0066cc;
            --bank-blue-soft: rgba(0, 102, 204, 0.1);
            --bank-bg: #f3f6fa;
            --bank-surface: #ffffff;
            --bank-border: #e2e8f0;
            --bank-text: #0f172a;
            --bank-muted: #64748b;
            --bank-success-bg: #dcfce7;
            --bank-success-text: #166534;
            --bank-danger-bg: #fee2e2;
            --bank-danger-text: #991b1b;
        }

        body {
            background-color: var(--bank-bg);
            color: var(--bank-text);
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        .tabular-nums {
            font-variant-numeric: tabular-nums;
        }

        /* Barra superior estilo banca digital */
        .bank-navbar {
            background: linear-gradient(90deg, var(--bank-navy-dark) 0%, var(--bank-navy) 65%, #0a356e 100%);
            border-bottom: 3px solid var(--bank-blue);
            box-shadow: 0 4px 18px rgba(7, 33, 70, 0.14);
            padding-top: 0.65rem;
            padding-bottom: 0.65rem;
        }

        .bank-brand {
            font-weight: 800;
            letter-spacing: -0.02em;
            font-size: 1.2rem;
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            color: #ffffff !important;
        }

        .bank-brand-mark {
            width: 32px;
            height: 32px;
            border-radius: 9px;
            background: linear-gradient(135deg, #1d8cf8 0%, #005bb5 100%);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 0.95rem;
            color: #fff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
        }

        .bank-navbar .nav-link {
            color: rgba(255, 255, 255, 0.78);
            font-weight: 500;
            font-size: 0.92rem;
            border-radius: 8px;
            padding: 0.45rem 0.75rem;
            transition: all 0.18s ease;
        }

        .bank-navbar .nav-link:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.08);
        }

        .bank-navbar .nav-link.active {
            color: #ffffff;
            font-weight: 600;
            background-color: rgba(29, 140, 248, 0.22);
            box-shadow: inset 0 -2px 0 #38bdf8;
        }

        .bank-user-pill {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.16);
            color: #f8fafc;
            font-size: 0.84rem;
            font-weight: 600;
            padding: 0.35rem 0.75rem;
            border-radius: 999px;
        }

        /* Tarjetas y componentes reutilizables en las vistas */
        .bank-card {
            background: var(--bank-surface);
            border: 1px solid var(--bank-border);
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        }

        .bank-hero-card {
            background: linear-gradient(135deg, var(--bank-navy) 0%, #0d3b75 100%);
            color: #ffffff;
            border: none;
            border-radius: 18px;
            box-shadow: 0 10px 24px rgba(7, 33, 70, 0.18);
        }

        .bank-alert {
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.05);
        }
    </style>
    @stack('styles')
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bank-navbar d-print-none sticky-top">
        <div class="container">
            <a class="navbar-brand bank-brand" href="{{ route('inicio') }}">
                <span class="bank-brand-mark">F</span>
                <span>FinanzApp</span>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                    aria-controls="menu" aria-expanded="false" aria-label="Menú">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu">
                <div class="navbar-nav me-auto gap-1 my-2 my-lg-0 ms-lg-3">
                    <a class="nav-link {{ request()->routeIs('inicio') ? 'active' : '' }}" href="{{ route('inicio') }}">Inicio</a>

                    {{-- Los módulos de los demás integrantes aparecen cuando existen sus rutas --}}
                    @if (Route::has('transacciones.index'))
                        <a class="nav-link {{ request()->routeIs('transacciones.*') ? 'active' : '' }}" href="{{ route('transacciones.index') }}">Transacciones</a>
                    @endif
                    @if (Route::has('estado.index'))
                        <a class="nav-link {{ request()->routeIs('estado.*') ? 'active' : '' }}" href="{{ route('estado.index') }}">Estado de cuenta</a>
                    @endif
                    @if (Route::has('presupuestos.index'))
                        <a class="nav-link {{ request()->routeIs('presupuestos.*') ? 'active' : '' }}" href="{{ route('presupuestos.index') }}">Presupuestos</a>
                    @endif
                    @if (Route::has('metas.index'))
                        <a class="nav-link {{ request()->routeIs('metas.*') ? 'active' : '' }}" href="{{ route('metas.index') }}">Metas</a>
                    @endif

                    <a class="nav-link {{ request()->routeIs('reportes.*') ? 'active' : '' }}" href="{{ route('reportes.index') }}">Reportes</a>
                    <a class="nav-link {{ request()->routeIs('perfil.*') ? 'active' : '' }}" href="{{ route('perfil.edit') }}">Perfil</a>
                </div>

                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <span class="bank-user-pill tabular-nums">{{ auth()->user()->name }} · {{ auth()->user()->moneda }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="mb-0">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-light rounded-pill px-3">Cerrar sesión</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main class="container mt-4 mb-5">
        @if (session('success'))
            <div class="alert alert-success bank-alert">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger bank-alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('contenido')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>