@extends('layouts.app')

@section('titulo', 'Transacciones · FinanzApp')

@push('styles')
<style>
    .tx-index-hero {
        background: linear-gradient(135deg, #072146 0%, #0d3b75 100%);
        color: #ffffff;
        border: none;
        border-radius: 18px;
        box-shadow: 0 10px 24px rgba(7, 33, 70, 0.16);
    }

    .tx-filter-card .form-label {
        font-weight: 600;
        font-size: 0.78rem;
        color: #475569;
        margin-bottom: 0.3rem;
    }

    .tx-filter-card .form-control,
    .tx-filter-card .form-select {
        border-radius: 10px;
        border-color: #cbd5e1;
        padding: 0.52rem 0.75rem;
    }

    .tx-filter-card .form-control:focus,
    .tx-filter-card .form-select:focus {
        border-color: #0066cc;
        box-shadow: 0 0 0 3px rgba(0, 102, 204, 0.14);
    }

    .tx-kpi {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 15px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
    }

    .tx-kpi-ingreso {
        border-top: 4px solid #15803d;
    }

    .tx-kpi-gasto {
        border-top: 4px solid #b91c1c;
    }

    .tx-kpi-balance-pos {
        border-top: 4px solid #0066cc;
    }

    .tx-kpi-balance-neg {
        border-top: 4px solid #d97706;
    }

    .tx-kpi-label {
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748b;
    }

    .tx-kpi-value {
        font-size: 1.35rem;
        font-weight: 800;
        letter-spacing: -0.02em;
    }

    .tx-table thead th {
        background-color: #f8fafc;
        color: #475569;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        border-bottom: 1px solid #e2e8f0;
        padding-top: 0.8rem;
        padding-bottom: 0.8rem;
    }

    .tx-table tbody td {
        padding-top: 0.82rem;
        padding-bottom: 0.82rem;
        border-color: #f1f5f9;
    }

    .tx-pill-ingreso {
        background-color: #dcfce7;
        color: #166534;
        font-weight: 600;
        padding: 0.28rem 0.68rem;
        border-radius: 999px;
        font-size: 0.78rem;
    }

    .tx-pill-gasto {
        background-color: #fee2e2;
        color: #991b1b;
        font-weight: 600;
        padding: 0.28rem 0.68rem;
        border-radius: 999px;
        font-size: 0.78rem;
    }
</style>
@endpush

@section('contenido')
    @php($balance = $ingresos - $gastos)

    <div class="tx-index-hero p-4 mb-4">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            <div>
                <div class="text-uppercase small fw-semibold mb-1" style="color: #93c5fd; letter-spacing: 0.06em;">
                    Control de ingresos y gastos
                </div>
                <h1 class="h3 fw-bold mb-0 text-white">Transacciones</h1>
            </div>

            <div class="d-flex flex-wrap gap-2">
                @if (Route::has('estado.index'))
                    <a href="{{ route('estado.index') }}" class="btn btn-outline-light rounded-3 px-3">
                        Estado de cuenta
                    </a>
                @endif
                <a href="{{ route('transacciones.create') }}" class="btn btn-light fw-semibold rounded-3 px-3" style="color: #072146;">
                    + Nueva transacción
                </a>
            </div>
        </div>
    </div>

    <form action="{{ route('transacciones.index') }}" method="GET" class="bank-card tx-filter-card p-3 p-md-4 mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-md-2">
                <label for="desde" class="form-label">Desde</label>
                <input type="date" id="desde" name="desde" value="{{ $filtros['desde'] ?? '' }}" class="form-control">
            </div>

            <div class="col-md-2">
                <label for="hasta" class="form-label">Hasta</label>
                <input type="date" id="hasta" name="hasta" value="{{ $filtros['hasta'] ?? '' }}" class="form-control">
            </div>

            <div class="col-md-2">
                <label for="tipo" class="form-label">Tipo</label>
                <select id="tipo" name="tipo" class="form-select">
                    <option value="">Todos</option>
                    @foreach (\App\Models\Transaccion::TIPOS as $tipo)
                        <option value="{{ $tipo }}" {{ ($filtros['tipo'] ?? '') === $tipo ? 'selected' : '' }}>
                            {{ ucfirst($tipo) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label for="categoria_id" class="form-label">Categoría</label>
                <select id="categoria_id" name="categoria_id" class="form-select">
                    <option value="">Todas</option>
                    @foreach ($categorias as $cat)
                        <option value="{{ $cat->id }}" {{ (string) ($filtros['categoria_id'] ?? '') === (string) $cat->id ? 'selected' : '' }}>
                            {{ $cat->nombre }} ({{ $cat->tipo }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary rounded-3 fw-semibold px-3 flex-grow-1">Filtrar</button>
                <a href="{{ route('transacciones.index') }}" class="btn btn-outline-secondary rounded-3 px-3">Limpiar</a>
            </div>
        </div>
    </form>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="tx-kpi tx-kpi-ingreso h-100">
                <div class="card-body p-3">
                    <div class="tx-kpi-label mb-1">Ingresos (según filtros)</div>
                    <div class="tx-kpi-value tabular-nums text-success">
                        {{ \App\Support\Dinero::formato($ingresos, $usuario->moneda) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="tx-kpi tx-kpi-gasto h-100">
                <div class="card-body p-3">
                    <div class="tx-kpi-label mb-1">Gastos (según filtros)</div>
                    <div class="tx-kpi-value tabular-nums text-danger">
                        {{ \App\Support\Dinero::formato($gastos, $usuario->moneda) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="tx-kpi {{ $balance >= 0 ? 'tx-kpi-balance-pos' : 'tx-kpi-balance-neg' }} h-100">
                <div class="card-body p-3">
                    <div class="tx-kpi-label mb-1">Balance</div>
                    <div class="tx-kpi-value tabular-nums {{ $balance >= 0 ? 'text-primary' : 'text-warning' }}">
                        {{ \App\Support\Dinero::formato($balance, $usuario->moneda) }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bank-card overflow-hidden">
        <div class="table-responsive">
            <table class="table tx-table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Fecha</th>
                        <th>Tipo</th>
                        <th>Categoría</th>
                        <th>Descripción</th>
                        <th class="text-end">Monto</th>
                        <th class="text-end pe-4">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transacciones as $mov)
                        @php($esIngreso = $mov->tipo === 'ingreso')
                        <tr>
                            <td class="ps-4 tabular-nums text-muted small">{{ $mov->fecha_hora->format('d/m/Y H:i') }}</td>
                            <td>
                                <span class="{{ $esIngreso ? 'tx-pill-ingreso' : 'tx-pill-gasto' }}">
                                    {{ ucfirst($mov->tipo) }}
                                </span>
                            </td>
                            <td class="fw-medium">{{ $mov->categoria?->nombre ?? 'Sin categoría' }}</td>
                            <td class="text-secondary">{{ $mov->descripcion }}</td>
                            <td class="text-end tabular-nums fw-bold {{ $esIngreso ? 'text-success' : 'text-danger' }}">
                                {{ $esIngreso ? '+' : '-' }}{{ \App\Support\Dinero::formato($mov->monto, $usuario->moneda) }}
                            </td>
                            <td class="text-end pe-4 text-nowrap">
                                <a href="{{ route('transacciones.edit', $mov) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                    Editar
                                </a>
                                <form action="{{ route('transacciones.destroy', $mov) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('¿Eliminar este movimiento?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                        Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                No hay movimientos con estos filtros.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $transacciones->links('pagination::bootstrap-5') }}
    </div>
@endsection