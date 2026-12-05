@extends('layouts.app')

@section('titulo', 'Presupuestos · FinanzApp')

@push('styles')
<style>
    .presupuesto-hero, .meta-hero {
        background: linear-gradient(135deg, #072146 0%, #0d3b75 100%);
        color: #fff;
        border-radius: 18px;
        box-shadow: 0 10px 24px rgba(7, 33, 70, .16);
    }

    .finance-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, .04);
    }

    .finance-progress {
        height: 12px;
        background: #e2e8f0;
        border-radius: 999px;
    }

    .finance-progress .progress-bar {
        border-radius: inherit;
        transition: width .25s ease;
    }

    .finance-label {
        color: #475569;
        font-size: .82rem;
        font-weight: 700;
    }
</style>
@endpush

@section('contenido')
    <div class="presupuesto-hero p-4 p-md-5 mb-4">
        <div class="small text-uppercase fw-semibold mb-2" style="color:#93c5fd; letter-spacing:.06em;">
            Planeación mensual
        </div>
        <h1 class="h3 fw-bold mb-2 text-white">Presupuestos por categoría</h1>
        <p class="mb-0" style="color:rgba(255,255,255,.8)">
            Establece un límite mensual y compara el gasto registrado con tu presupuesto.
        </p>
    </div>

    <div class="finance-card p-3 p-md-4 mb-4">
        <form action="{{ route('presupuestos.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-sm-6 col-md-4">
                <label for="mes-filtro" class="form-label finance-label">Mes consultado</label>
                <input id="mes-filtro" name="mes" type="month" class="form-control"
                       value="{{ request('mes', $mes->format('Y-m')) }}">
            </div>
            <div class="col-sm-auto">
                <button class="btn btn-outline-primary px-4" type="submit">Consultar mes</button>
            </div>
        </form>
    </div>

    <div class="finance-card p-3 p-md-4 mb-4">
        <h2 class="h5 fw-bold mb-3">Crear presupuesto</h2>
        @if ($categorias->isEmpty())
            <p class="text-muted mb-0">No hay categorías de gasto disponibles.</p>
        @else
            <form action="{{ route('presupuestos.store') }}" method="POST" class="row g-3 align-items-end">
                @csrf
                <div class="col-md-4">
                    <label for="categoria_id" class="form-label finance-label">Categoría de gasto</label>
                    <select id="categoria_id" name="categoria_id" class="form-select" required>
                        <option value="">Selecciona una categoría</option>
                        @foreach ($categorias as $categoria)
                            <option value="{{ $categoria->id }}" @selected(old('categoria_id') == $categoria->id)>
                                {{ $categoria->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6 col-md-3">
                    <label for="mes" class="form-label finance-label">Mes</label>
                    <input id="mes" name="mes" type="month" class="form-control"
                           value="{{ old('mes', $mes->format('Y-m')) }}" required>
                </div>
                <div class="col-sm-6 col-md-3">
                    <label for="limite_mensual" class="form-label finance-label">Límite mensual ({{ $moneda }})</label>
                    <input id="limite_mensual" name="limite_mensual" type="number" min="0.01" step="0.01"
                           class="form-control" value="{{ old('limite_mensual') }}" required>
                </div>
                <div class="col-md-2 d-grid">
                    <button class="btn btn-primary" type="submit">Guardar</button>
                </div>
            </form>
        @endif
    </div>

    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <h2 class="h5 fw-bold mb-0">Presupuestos de {{ ucfirst($mes->locale('es')->translatedFormat('F Y')) }}</h2>
        <span class="small text-muted">Verde: &lt;70% · Amarillo: 70–89% · Rojo: ≥90%</span>
    </div>

    <div class="row g-3">
        @forelse ($presupuestos as $presupuesto)
            <div class="col-12 col-xl-6">
                <article class="finance-card p-3 p-md-4 h-100">
                    <div class="d-flex justify-content-between align-items-start gap-3 mb-2">
                        <div>
                            <h3 class="h6 fw-bold mb-1">{{ $presupuesto->categoria->nombre }}</h3>
                            <div class="small text-muted">{{ \Carbon\Carbon::createFromFormat('Y-m', $presupuesto->mes)->locale('es')->translatedFormat('F Y') }}</div>
                        </div>
                        <span class="badge text-bg-{{ $presupuesto->color_alerta }}">
                            {{ $presupuesto->porcentaje_consumido }}% utilizado
                        </span>
                    </div>

                    <div class="d-flex justify-content-between small mb-2">
                        <span>{{ \App\Support\Dinero::formato($presupuesto->consumido, $moneda) }} gastados</span>
                        <span class="fw-semibold">Límite: {{ \App\Support\Dinero::formato($presupuesto->limite_mensual, $moneda) }}</span>
                    </div>
                    <div class="progress finance-progress mb-4" role="progressbar"
                         aria-label="Consumo del presupuesto de {{ $presupuesto->categoria->nombre }}"
                         aria-valuemin="0" aria-valuemax="100"
                         aria-valuenow="{{ min(100, $presupuesto->porcentaje_consumido) }}">
                        <div class="progress-bar bg-{{ $presupuesto->color_alerta }}"
                             style="width: {{ min(100, $presupuesto->porcentaje_consumido) }}%"></div>
                    </div>

                    <details>
                        <summary class="small fw-semibold text-primary" style="cursor:pointer">Editar presupuesto</summary>
                        <form action="{{ route('presupuestos.update', $presupuesto) }}" method="POST" class="row g-2 mt-2">
                            @csrf
                            @method('PUT')
                            <div class="col-md-5">
                                <label for="categoria-{{ $presupuesto->id }}" class="form-label finance-label">Categoría</label>
                                <select id="categoria-{{ $presupuesto->id }}" name="categoria_id" class="form-select" required>
                                    @foreach ($categorias as $categoria)
                                        <option value="{{ $categoria->id }}" @selected($categoria->id === $presupuesto->categoria_id)>
                                            {{ $categoria->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-sm-6 col-md-3">
                                <label for="mes-{{ $presupuesto->id }}" class="form-label finance-label">Mes</label>
                                <input id="mes-{{ $presupuesto->id }}" name="mes" type="month" class="form-control"
                                       value="{{ $presupuesto->mes }}" required>
                            </div>
                            <div class="col-sm-6 col-md-4">
                                <label for="limite-{{ $presupuesto->id }}" class="form-label finance-label">Límite mensual</label>
                                <input id="limite-{{ $presupuesto->id }}" name="limite_mensual" type="number"
                                       min="0.01" step="0.01" class="form-control"
                                       value="{{ $presupuesto->limite_mensual }}" required>
                            </div>
                            <div class="col-12 d-flex gap-2 mt-3">
                                <button class="btn btn-primary btn-sm" type="submit">Guardar cambios</button>
                            </div>
                        </form>
                        <form action="{{ route('presupuestos.destroy', $presupuesto) }}" method="POST" class="mt-2">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm" type="submit">Eliminar presupuesto</button>
                        </form>
                    </details>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="finance-card p-4 text-center text-muted">
                    No tienes presupuestos para este mes. Crea uno para comenzar a controlar tus gastos.
                </div>
            </div>
        @endforelse
    </div>
@endsection
