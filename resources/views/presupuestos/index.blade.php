@extends('layouts.finanzas')

@section('title', 'Presupuestos')

@section('content')
    <h1>Presupuestos mensuales</h1>
    <p class="muted">Define un límite por categoría y sigue tus gastos del mes.</p>

    <form method="GET" action="{{ route('presupuestos.index') }}" class="inline" style="margin: 20px 0">
        <label for="mes-filtro">Mes
            <input id="mes-filtro" type="month" name="mes" value="{{ $mes }}">
        </label>
        <button type="submit">Ver mes</button>
    </form>

    <section class="panel" aria-labelledby="crear-presupuesto">
        <h2 id="crear-presupuesto">Crear presupuesto</h2>
        @if ($categorias->isEmpty())
            <p class="muted">Primero necesitas una categoría de tipo gasto para crear un presupuesto.</p>
        @else
            <form method="POST" action="{{ route('presupuestos.store') }}" class="fields">
                @csrf
                <label for="categoria_id">Categoría
                    <select id="categoria_id" name="categoria_id" required>
                        @foreach ($categorias as $categoria)
                            <option value="{{ $categoria->id }}" @selected(old('categoria_id') == $categoria->id)>
                                {{ $categoria->nombre }}
                            </option>
                        @endforeach
                    </select>
                </label>
                <label for="mes">Mes
                    <input id="mes" type="month" name="mes" value="{{ old('mes', $mes) }}" required>
                </label>
                <label for="limite_mensual">Límite mensual
                    <input id="limite_mensual" type="number" name="limite_mensual" min="0.01" step="0.01" value="{{ old('limite_mensual') }}" required>
                </label>
                <button type="submit">Guardar presupuesto</button>
            </form>
        @endif
    </section>

    <div class="grid">
        @forelse ($presupuestos as $presupuesto)
            <article class="card">
                <h2>{{ $presupuesto->categoria->nombre }}</h2>
                <p class="muted">{{ $presupuesto->mes->translatedFormat('F Y') }}</p>
                <p>
                    <strong>${{ number_format($presupuesto->consumido, 2) }}</strong>
                    de ${{ number_format((float) $presupuesto->limite_mensual, 2) }} consumidos
                    <span>({{ $presupuesto->porcentaje_consumido }}%)</span>
                </p>
                <div class="progress" role="progressbar"
                     aria-label="Porcentaje consumido en {{ $presupuesto->categoria->nombre }}"
                     aria-valuemin="0" aria-valuemax="100"
                     aria-valuenow="{{ min(100, $presupuesto->porcentaje_consumido) }}">
                    <span style="width: {{ min(100, $presupuesto->porcentaje_consumido) }}%; background: {{ $presupuesto->color_progreso }}"></span>
                </div>

                <form method="POST" action="{{ route('presupuestos.update', $presupuesto) }}" class="fields" style="margin-top: 18px">
                    @csrf
                    @method('PUT')
                    <label for="categoria-{{ $presupuesto->id }}">Categoría
                        <select id="categoria-{{ $presupuesto->id }}" name="categoria_id" required>
                            @foreach ($categorias as $categoria)
                                <option value="{{ $categoria->id }}" @selected($categoria->id === $presupuesto->categoria_id)>
                                    {{ $categoria->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </label>
                    <label for="mes-{{ $presupuesto->id }}">Mes
                        <input id="mes-{{ $presupuesto->id }}" type="month" name="mes" value="{{ $presupuesto->mes->format('Y-m') }}" required>
                    </label>
                    <label for="limite-{{ $presupuesto->id }}">Límite mensual
                        <input id="limite-{{ $presupuesto->id }}" type="number" name="limite_mensual" min="0.01" step="0.01" value="{{ $presupuesto->limite_mensual }}" required>
                    </label>
                    <button type="submit">Actualizar</button>
                </form>
                <form method="POST" action="{{ route('presupuestos.destroy', $presupuesto) }}" class="danger-action">
                    @csrf
                    @method('DELETE')
                    <button class="danger" type="submit">Eliminar</button>
                </form>
            </article>
        @empty
            <p class="muted">No hay presupuestos registrados para {{ $mes }}.</p>
        @endforelse
    </div>
@endsection
