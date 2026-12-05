@extends('layouts.app')

@section('titulo', 'Metas de ahorro · FinanzApp')

@push('styles')
<style>
    .meta-hero {
        background: linear-gradient(135deg, #072146 0%, #0d3b75 100%);
        color: #fff;
        border-radius: 18px;
        box-shadow: 0 10px 24px rgba(7, 33, 70, .16);
    }

    .meta-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, .04);
    }

    .meta-progress {
        height: 12px;
        background: #e2e8f0;
        border-radius: 999px;
    }

    .meta-progress .progress-bar {
        border-radius: inherit;
        transition: width .25s ease;
    }

    .meta-label {
        color: #475569;
        font-size: .82rem;
        font-weight: 700;
    }
</style>
@endpush

@section('contenido')
    <div class="meta-hero p-4 p-md-5 mb-4">
        <div class="small text-uppercase fw-semibold mb-2" style="color:#93c5fd; letter-spacing:.06em;">
            Ahorro con propósito
        </div>
        <h1 class="h3 fw-bold mb-2 text-white">Mis metas</h1>
        <p class="mb-0" style="color:rgba(255,255,255,.8)">
            Define un objetivo, una fecha límite y registra tus abonos para seguir tu avance.
        </p>
    </div>

    <div class="meta-card p-3 p-md-4 mb-4">
        <h2 class="h5 fw-bold mb-3">Crear meta de ahorro</h2>
        <form action="{{ route('metas.store') }}" method="POST" class="row g-3 align-items-end">
            @csrf
            <div class="col-md-4">
                <label for="nombre" class="form-label meta-label">Nombre de la meta</label>
                <input id="nombre" name="nombre" type="text" maxlength="120" class="form-control"
                       value="{{ old('nombre') }}" placeholder="Ej. Fondo de emergencia" required>
            </div>
            <div class="col-sm-6 col-md-3">
                <label for="monto_objetivo" class="form-label meta-label">Monto objetivo ({{ $moneda }})</label>
                <input id="monto_objetivo" name="monto_objetivo" type="number" min="0.01" step="0.01"
                       class="form-control" value="{{ old('monto_objetivo') }}" required>
            </div>
            <div class="col-sm-6 col-md-3">
                <label for="fecha_limite" class="form-label meta-label">Fecha límite</label>
                <input id="fecha_limite" name="fecha_limite" type="date" class="form-control"
                       value="{{ old('fecha_limite') }}" required>
            </div>
            <div class="col-md-2 d-grid">
                <button class="btn btn-primary" type="submit">Crear meta</button>
            </div>
        </form>
    </div>

    <div class="row g-3">
        @forelse ($metas as $meta)
            <div class="col-12 col-xl-6">
                <article class="meta-card p-3 p-md-4 h-100">
                    <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                        <div>
                            <h2 class="h5 fw-bold mb-1">{{ $meta->nombre }}</h2>
                            <div class="small text-muted">Fecha límite: {{ $meta->fecha_limite->format('d/m/Y') }}</div>
                        </div>
                        <span class="badge text-bg-primary">{{ $meta->progreso }}%</span>
                    </div>

                    <div class="d-flex justify-content-between flex-wrap gap-2 mb-2">
                        <span class="fw-semibold">{{ \App\Support\Dinero::formato($meta->capital_acumulado, $moneda) }} acumulados</span>
                        <span class="text-muted">Objetivo: {{ \App\Support\Dinero::formato($meta->monto_objetivo, $moneda) }}</span>
                    </div>
                    <div class="progress meta-progress mb-2" role="progressbar" aria-label="Progreso de {{ $meta->nombre }}"
                         aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $meta->progreso_barra }}">
                        <div class="progress-bar bg-success" style="width: {{ $meta->progreso_barra }}%"></div>
                    </div>
                    <div class="small text-muted mb-4">
                        @if ($meta->capital_acumulado >= (float) $meta->monto_objetivo)
                            ¡Meta alcanzada!
                        @else
                            Restan {{ \App\Support\Dinero::formato((float) $meta->monto_objetivo - $meta->capital_acumulado, $moneda) }}
                        @endif
                    </div>

                    <form action="{{ route('metas.abonos.store', $meta) }}" method="POST" class="row g-2 align-items-end mb-4">
                        @csrf
                        <div class="col-sm-5">
                            <label for="abono-{{ $meta->id }}" class="form-label meta-label">Nuevo abono ({{ $moneda }})</label>
                            <input id="abono-{{ $meta->id }}" name="monto" type="number" min="0.01" step="0.01"
                                   class="form-control" required>
                        </div>
                        <div class="col-sm-4">
                            <label for="fecha-abono-{{ $meta->id }}" class="form-label meta-label">Fecha</label>
                            <input id="fecha-abono-{{ $meta->id }}" name="fecha_hora" type="datetime-local"
                                   class="form-control" value="{{ now()->format('Y-m-d\TH:i') }}" required>
                        </div>
                        <div class="col-sm-3 d-grid">
                            <button class="btn btn-success" type="submit">Abonar</button>
                        </div>
                    </form>

                    <details>
                        <summary class="small fw-semibold text-primary" style="cursor:pointer">Editar meta</summary>
                        <form action="{{ route('metas.update', $meta) }}" method="POST" class="row g-2 mt-2">
                            @csrf
                            @method('PUT')
                            <div class="col-md-5">
                                <label for="nombre-{{ $meta->id }}" class="form-label meta-label">Nombre</label>
                                <input id="nombre-{{ $meta->id }}" name="nombre" type="text" maxlength="120"
                                       class="form-control" value="{{ $meta->nombre }}" required>
                            </div>
                            <div class="col-sm-6 col-md-3">
                                <label for="objetivo-{{ $meta->id }}" class="form-label meta-label">Monto objetivo</label>
                                <input id="objetivo-{{ $meta->id }}" name="monto_objetivo" type="number"
                                       min="0.01" step="0.01" class="form-control" value="{{ $meta->monto_objetivo }}" required>
                            </div>
                            <div class="col-sm-6 col-md-4">
                                <label for="fecha-limite-{{ $meta->id }}" class="form-label meta-label">Fecha límite</label>
                                <input id="fecha-limite-{{ $meta->id }}" name="fecha_limite" type="date"
                                       class="form-control" value="{{ $meta->fecha_limite->format('Y-m-d') }}" required>
                            </div>
                            <div class="col-12 d-flex gap-2 mt-3">
                                <button class="btn btn-primary btn-sm" type="submit">Guardar cambios</button>
                            </div>
                        </form>
                        <form action="{{ route('metas.destroy', $meta) }}" method="POST" class="mt-2">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm" type="submit">Eliminar meta</button>
                        </form>
                    </details>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="meta-card p-4 text-center text-muted">
                    Aún no tienes metas. Crea una para comenzar a ahorrar.
                </div>
            </div>
        @endforelse
    </div>
@endsection
