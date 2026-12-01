<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | {{ config('app.name', 'FinanzApp') }}</title>
    <style>
        :root { font-family: Inter, ui-sans-serif, system-ui, sans-serif; color: #172033; background: #f4f7fb; }
        * { box-sizing: border-box; }
        body { margin: 0; }
        header { background: #102a43; color: white; }
        nav, main { width: min(1120px, calc(100% - 32px)); margin: auto; }
        nav { display: flex; align-items: center; gap: 20px; min-height: 64px; }
        nav a { color: white; text-decoration: none; font-weight: 650; }
        nav a:first-child { margin-right: auto; font-size: 1.15rem; }
        main { padding: 36px 0 64px; }
        h1, h2, p { margin-top: 0; }
        h1 { margin-bottom: 8px; }
        .muted { color: #64748b; }
        .panel, .card { background: white; border: 1px solid #e2e8f0; border-radius: 14px; padding: 22px; box-shadow: 0 4px 16px #0f172a0a; }
        .panel { margin: 24px 0; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px; }
        .fields { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; align-items: end; }
        label { display: grid; gap: 6px; font-size: .9rem; font-weight: 600; }
        input, select, button { width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font: inherit; }
        button { border: 0; background: #2563eb; color: white; font-weight: 650; cursor: pointer; }
        button.danger { background: #b91c1c; }
        .inline { display: flex; gap: 8px; align-items: end; margin-top: 16px; }
        .inline label { flex: 1; }
        .inline button { width: auto; }
        .flash { padding: 12px 16px; margin: 18px 0; border-radius: 8px; background: #dcfce7; color: #166534; }
        .errors { padding: 12px 16px; margin: 18px 0; border-radius: 8px; background: #fee2e2; color: #991b1b; }
        .errors ul { margin: 0; padding-left: 20px; }
        .progress { height: 12px; overflow: hidden; border-radius: 999px; background: #e2e8f0; }
        .progress span { display: block; height: 100%; border-radius: inherit; }
        .card h2 { margin-bottom: 6px; }
        .card form + form { border-top: 1px solid #e2e8f0; margin-top: 18px; padding-top: 14px; }
        .danger-action { margin-top: 10px; }
        @media (max-width: 520px) { nav { gap: 12px; } main { padding-top: 24px; } .inline { align-items: stretch; flex-direction: column; } .inline button { width: 100%; } }
    </style>
</head>
<body>
    <header>
        <nav aria-label="Navegación principal">
            <a href="{{ route('presupuestos.index') }}">FinanzApp</a>
            <a href="{{ route('presupuestos.index') }}">Presupuestos</a>
            <a href="{{ route('metas.index') }}">Metas</a>
        </nav>
    </header>
    <main>
        @if (session('status'))
            <div class="flash" role="status">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="errors" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>
