@extends('layouts.app')

@section('titulo', 'Inicio · FinanzApp')

@push('styles')
<style>
    .kpi-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        transition: transform 0.16s ease, box-shadow 0.16s ease;
    }

    .kpi-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 22px rgba(15, 23, 42, 0.07);
    }

    .kpi-ingreso {
        border-top: 4px solid #15803d;
    }

    .kpi-gasto {
        border-top: 4px solid #b91c1c;
    }

    .kpi-ahorro-positivo {
        border-top: 4px solid #0066cc;
    }

    .kpi-ahorro-negativo {
        border-top: 4px solid #d97706;
    }

    .kpi-label {
        font-size: 0.78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748b;
    }

    .kpi-value {
        font-size: 1.55rem;
        font-weight: 800;
        letter-spacing: -0.02em;
    }

    .bank-table thead th {
        background-color: #f8fafc;
        color: #475569;
        font-size: 0.76rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        border-bottom: 1px solid #e2e8f0;
        padding-top: 0.85rem;
        padding-bottom: 0.85rem;
    }

    .bank-table tbody td {
        padding-top: 0.9rem;
        padding-bottom: 0.9rem;
        vertical-align: middle;
        border-color: #f1f5f9;
    }

    .pill-ingreso {
        background-color: #dcfce7;
        color: #166534;
        font-weight: 600;
        padding: 0.3rem 0.7rem;
        border-radius: 999px;
        font-size: 0.78rem;
    }

    .pill-gasto {
        background-color: #fee2e2;
        color: #991b1b;
        font-weight: 600;
        padding: 0.3rem 0.7rem;
        border-radius: 999px;
        font-size: 0.78rem;
    }
</style>
@endpush

@section('contenido')
    <div class="bank-hero-card p-4 p-md-5 mb-4">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            <div>
                <div class="text-uppercase small fw-semibold mb-1" style="color: #93c5fd; letter-spacing: 0.06em;">
                    Resumen de {{ $mes }}
                </div>
                <h1 class="h3 fw-bold mb-1 text-white">Hola, {{ $usuario->name }}</h1>
                <p class="mb-0 small" style="color: rgba(255, 255, 255, 0.78);">
                    Consulta tu balance mensual y movimientos recientes en {{ $usuario->moneda }}.
                </p>
            </div>

            <div class="d-flex flex-wrap gap-2">
                @if (Route::has('transacciones.create'))
                    <a href="{{ route('transacciones.create') }}" class="btn btn-light fw-semibold px-3 py-2 rounded-3" style="color: #072146;">
                        + Nueva transacción
                    </a>
                @endif
                @if (Route::has('estado.index'))
                    <a href="{{ route('estado.index') }}" class="btn btn-outline-light fw-medium px-3 py-2 rounded-3">
                        Estado de cuenta
                    </a>
                @endif
            </div>
        </div>
    </div>

    @unless ($disponible)
        <div class="alert alert-info bank-alert mb-4">
            El módulo de transacciones todavía no está disponible. Cuando se integre, aquí verás tu balance del mes.
        </div>
    @endunless

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="kpi-card kpi-ingreso h-100">
                <div class="card-body p-4">
                    <div class="kpi-label mb-2">Ingresos del mes</div>
                    <div class="kpi-value tabular-nums text-success">
                        {{ \App\Support\Dinero::formato($totales['ingresos'], $usuario->moneda) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="kpi-card kpi-gasto h-100">
                <div class="card-body p-4">
                    <div class="kpi-label mb-2">Gastos del mes</div>
                    <div class="kpi-value tabular-nums text-danger">
                        {{ \App\Support\Dinero::formato($totales['gastos'], $usuario->moneda) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="kpi-card {{ $totales['ahorro'] >= 0 ? 'kpi-ahorro-positivo' : 'kpi-ahorro-negativo' }} h-100">
                <div class="card-body p-4">
                    <div class="kpi-label mb-2">Ahorro neto</div>
                    <div class="kpi-value tabular-nums {{ $totales['ahorro'] >= 0 ? 'text-primary' : 'text-warning' }}">
                        {{ \App\Support\Dinero::formato($totales['ahorro'], $usuario->moneda) }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bank-card overflow-hidden">
        <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center bg-white">
            <h2 class="h6 fw-bold mb-0">Últimos movimientos</h2>
            <a href="{{ route('reportes.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                Ver reportes
            </a>
        </div>

        <div class="table-responsive">
            <table class="table bank-table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Fecha</th>
                        <th>Tipo</th>
                        <th>Categoría</th>
                        <th>Descripción</th>
                        <th class="text-end pe-4">Monto</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ultimas as $mov)
                        @php $esIngreso = strtolower($mov->tipo) === 'ingreso'; @endphp
                        <tr>
                            <td class="ps-4 tabular-nums text-muted small">
                                {{ $mov->fecha_hora->format('d/m/Y H:i') }}
                            </td>
                            <td>
                                <span class="{{ $esIngreso ? 'pill-ingreso' : 'pill-gasto' }}">
                                    {{ ucfirst(strtolower($mov->tipo)) }}
                                </span>
                            </td>
                            <td class="fw-medium">{{ $mov->categoria ?? 'Sin categoría' }}</td>
                            <td class="text-secondary">{{ $mov->descripcion }}</td>
                            <td class="text-end pe-4 tabular-nums fw-bold {{ $esIngreso ? 'text-success' : 'text-danger' }}">
                                {{ $esIngreso ? '+' : '-' }}{{ \App\Support\Dinero::formato($mov->monto, $usuario->moneda) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                Aún no tienes movimientos registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection