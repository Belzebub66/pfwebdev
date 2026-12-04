<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'FinanzApp')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark d-print-none">
        <div class="container">
            <a class="navbar-brand" href="{{ route('inicio') }}">FinanzApp</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                    aria-controls="menu" aria-expanded="false" aria-label="Menú">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu">
                <div class="navbar-nav me-auto">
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

                <div class="d-flex align-items-center">
                    <span class="navbar-text me-3">{{ auth()->user()->name }} · {{ auth()->user()->moneda }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="mb-0">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-light">Cerrar sesión</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main class="container mt-4 mb-5">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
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
