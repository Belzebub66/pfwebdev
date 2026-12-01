@extends('layouts.finanzas')

@section('title', 'Metas')

@section('content')
    <h1>Mis metas</h1>
    <p class="muted">Ahorra de forma constante y revisa cuánto capital has acumulado.</p>

    <section class="panel" aria-labelledby="crear-meta">
        <h2 id="crear-meta">Crear meta</h2>
        <form method="POST" action="{{ route('metas.store') }}" class="fields">
            @csrf
            <label for="nombre">Nombre
                <input id="nombre" type="text" name="nombre" maxlength="120" value="{{ old('nombre') }}" required>
            </label>
            <label for="monto_objetivo">Monto objetivo
                <input id="monto_objetivo" type="number" name="monto_objetivo" min="0.01" step="0.01" value="{{ old('monto_objetivo') }}" required>
            </label>
            <label for="fecha_limite">Fecha límite
                <input id="fecha_limite" type="date" name="fecha_limite" value="{{ old('fecha_limite') }}" required>
            </label>
            <button type="submit">Guardar meta</button>
        </form>
    </section>

    <div class="grid">
        @forelse ($metas as $meta)
            <article class="card">
                <h2>{{ $meta->nombre }}</h2>
                <p class="muted">Fecha límite: {{ $meta->fecha_limite->format('d/m/Y') }}</p>
                <p>
                    <strong>${{ number_format($meta->capital_acumulado, 2) }}</strong>
                    acumulados de ${{ number_format((float) $meta->monto_objetivo, 2) }}
                    ({{ $meta->progreso }}%)
                </p>
                <div class="progress" role="progressbar" aria-label="Progreso de {{ $meta->nombre }}"
                     aria-valuemin="0" aria-valuemax="100"
                     aria-valuenow="{{ $meta->progreso_barra }}">
                    <span style="width: {{ $meta->progreso_barra }}%; background: #16a34a"></span>
                </div>

                <form method="POST" action="{{ route('metas.abonos.store', $meta) }}" class="inline">
                    @csrf
                    <label for="abono-{{ $meta->id }}">Abonar
                        <input id="abono-{{ $meta->id }}" type="number" name="monto" min="0.01" step="0.01" required>
                    </label>
                    <label for="fecha-abono-{{ $meta->id }}">Fecha
                        <input id="fecha-abono-{{ $meta->id }}" type="date" name="fecha" value="{{ now()->toDateString() }}" required>
                    </label>
                    <button type="submit">Registrar abono</button>
                </form>

                <form method="POST" action="{{ route('metas.update', $meta) }}" class="fields">
                    @csrf
                    @method('PUT')
                    <label for="nombre-{{ $meta->id }}">Nombre
                        <input id="nombre-{{ $meta->id }}" type="text" name="nombre" maxlength="120" value="{{ $meta->nombre }}" required>
                    </label>
                    <label for="objetivo-{{ $meta->id }}">Monto objetivo
                        <input id="objetivo-{{ $meta->id }}" type="number" name="monto_objetivo" min="0.01" step="0.01" value="{{ $meta->monto_objetivo }}" required>
                    </label>
                    <label for="limite-{{ $meta->id }}">Fecha límite
                        <input id="limite-{{ $meta->id }}" type="date" name="fecha_limite" value="{{ $meta->fecha_limite->format('Y-m-d') }}" required>
                    </label>
                    <button type="submit">Actualizar meta</button>
                </form>
                <form method="POST" action="{{ route('metas.destroy', $meta) }}" class="danger-action">
                    @csrf
                    @method('DELETE')
                    <button class="danger" type="submit">Eliminar meta</button>
                </form>

                @if ($meta->abonos->isNotEmpty())
                    <h3 style="margin: 22px 0 8px">Abonos recientes</h3>
                    <ul>
                        @foreach ($meta->abonos->sortByDesc('fecha')->take(5) as $abono)
                            <li>${{ number_format((float) $abono->monto, 2) }} — {{ $abono->fecha->format('d/m/Y') }}</li>
                        @endforeach
                    </ul>
                @endif
            </article>
        @empty
            <p class="muted">Aún no tienes metas. Crea una para comenzar a ahorrar.</p>
        @endforelse
    </div>
@endsection
