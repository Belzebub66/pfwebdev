@extends('layouts.app')

@section('titulo', 'Estado de cuenta · FinanzApp')

@push('styles')
<style>
    .stmt-header-card {
        background: linear-gradient(135deg, #072146 0%, #0d3b75 100%);
        color: #ffffff;
        border: none;
        border-radius: 18px;
        box-shadow: 0 10px 24px rgba(7, 33, 70, 0.16);
    }

    .stmt-kpi {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 15px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
    }

    .stmt-kpi-final {
        border: 1.5px solid #0066cc;
        box-shadow: 0 6px 18px rgba(0, 102, 204, 0.1);
    }

    .stmt-kpi-label {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748b;
    }

    .stmt-kpi-value {
        font-size: 1.35rem;
        font-weight: 800;
        letter-spacing: -0.02em;
    }

    .stmt-table thead th {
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

    .stmt-table tbody td {
        padding-top: 0.75rem;
        padding-bottom: 0.75rem;
        border-color: #f1f5f9;
    }

    .stmt-saldo-row {
        background-color: #f1f5f9 !important;
        color: #0f172a;
    }

    @media print {
        body {
            background: #ffffff !important;
        }
        .stmt-header-card {
            background: #072146 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .bank-card, .stmt-kpi {
            box-shadow: none !important;
        }
    }
</style>
@endpush

@section('contenido')
@php
    $moneda = $usuario->moneda;
    $parametros = ['desde' => $desde->format('Y-m-d'), 'hasta' => $hasta->format('Y-m-d')];
    $atajos = [
        'Este mes'        => [now()->startOfMonth(), now()->endOfMonth()],
        'Mes anterior'    => [now()->subMonthNoOverflow()->startOfMonth(), now()->subMonthNoOverflow()->endOfMonth()],
        'Últimos 3 meses' => [now()->subMonthsNoOverflow(2)->startOfMonth(), now()->endOfMonth()],
        'Este año'        => [now()->startOfYear(), now()->endOfYear()],
    ];
@endphp

    <div class="stmt-header-card p-4 mb-4">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            <div>
                <div class="text-uppercase small fw-semibold mb-1" style="color: #93c5fd; letter-spacing: 0.06em;">
                    Consulta de movimientos por periodo
                </div>
                <h1 class="h3 fw-bold mb-1 text-white">Estado de cuenta</h1>
                <div class="small" style="color: rgba(255, 255, 255, 0.8);">
                    {{ $usuario->name }} · Del {{ $desde->format('d/m/Y') }} al {{ $hasta->format('d/m/Y') }} · {{ $moneda }}
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2 d-print-none">
                <button type="button" class="btn btn-outline-light rounded-3 px-3" onclick="window.print()">
                    Imprimir
                </button>
                <a href="{{ route('estado.exportar', $parametros) }}" class="btn btn-success fw-semibold rounded-3 px-3">
                    Descargar CSV
                </a>
                <a href="{{ route('transacciones.create') }}" class="btn btn-light fw-semibold rounded-3 px-3" style="color: #072146;">
                    + Nueva transacción
                </a>
            </div>
        </div>
    </div>

    <form action="{{ route('estado.index') }}" method="GET" class="bank-card p-3 p-md-4 mb-4 d-print-none">
        <div class="row g-3 align-items-end">
            <div class="col-md-3">
                <label for="desde" class="form-label small fw-semibold text-secondary mb-1">Desde</label>
                <input type="date" id="desde" name="desde" value="{{ $desde->format('Y-m-d') }}" class="form-control rounded-3">
            </div>
            <div class="col-md-3">
                <label for="hasta" class="form-label small fw-semibold text-secondary mb-1">Hasta</label>
                <input type="date" id="hasta" name="hasta" value="{{ $hasta->format('Y-m-d') }}" class="form-control rounded-3">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100 rounded-3 fw-semibold">Consultar</button>
            </div>
            <div class="col-md-4 d-flex flex-wrap gap-1 justify-content-md-end">
                @foreach ($atajos as $texto => $rango)
                    <a class="btn btn-sm btn-outline-secondary rounded-pill px-3"
                       href="{{ route('estado.index', ['desde' => $rango[0]->format('Y-m-d'), 'hasta' => $rango[1]->format('Y-m-d')]) }}">
                        {{ $texto }}
                    </a>
                @endforeach
            </div>
        </div>
    </form>

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="stmt-kpi h-100">
                <div class="card-body p-3">
                    <div class="stmt-kpi-label mb-1">Saldo inicial</div>
                    <div class="stmt-kpi-value tabular-nums">
                        {{ \App\Support\Dinero::formato($saldoInicial, $moneda) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="stmt-kpi h-100">
                <div class="card-body p-3">
                    <div class="stmt-kpi-label mb-1">Total de abonos (ingresos)</div>
                    <div class="stmt-kpi-value tabular-nums text-success">
                        {{ \App\Support\Dinero::formato($totalAbonos, $moneda) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="stmt-kpi h-100">
                <div class="card-body p-3">
                    <div class="stmt-kpi-label mb-1">Total de cargos (gastos)</div>
                    <div class="stmt-kpi-value tabular-nums text-danger">
                        {{ \App\Support\Dinero::formato($totalCargos, $moneda) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="stmt-kpi stmt-kpi-final h-100">
                <div class="card-body p-3">
                    <div class="stmt-kpi-label mb-1">Saldo final</div>
                    <div class="stmt-kpi-value tabular-nums {{ $saldoFinal < 0 ? 'text-danger' : 'text-primary' }}">
                        {{ \App\Support\Dinero::formato($saldoFinal, $moneda) }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bank-card overflow-hidden">
        <div class="table-responsive">
            <table class="table stmt-table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Fecha</th>
                        <th>Descripción</th>
                        <th>Categoría</th>
                        <th class="text-end">Cargos</th>
                        <th class="text-end">Abonos</th>
                        <th class="text-end pe-4">Saldo</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="stmt-saldo-row">
                        <td class="ps-4 tabular-nums small">{{ $desde->format('d/m/Y') }}</td>
                        <td colspan="4"><strong>Saldo inicial</strong></td>
                        <td class="text-end pe-4 tabular-nums">
                            <strong>{{ \App\Support\Dinero::formato($saldoInicial, $moneda) }}</strong>
                        </td>
                    </tr>

                    @forelse ($movimientos as $m)
                        <tr>
                            <td class="ps-4 tabular-nums text-muted small">{{ $m->fecha_hora->format('d/m/Y H:i') }}</td>
                            <td class="fw-medium">{{ $m->descripcion }}</td>
                            <td class="text-secondary">{{ $m->categoria?->nombre ?? 'Sin categoría' }}</td>
                            <td class="text-end tabular-nums text-danger fw-semibold">
                                {{ $m->tipo === 'gasto' ? \App\Support\Dinero::formato($m->monto, $moneda) : '' }}
                            </td>
                            <td class="text-end tabular-nums text-success fw-semibold">
                                {{ $m->tipo === 'ingreso' ? \App\Support\Dinero::formato($m->monto, $moneda) : '' }}
                            </td>
                            <td class="text-end pe-4 tabular-nums fw-bold {{ $m->saldo < 0 ? 'text-danger' : '' }}">
                                {{ \App\Support\Dinero::formato($m->saldo, $moneda) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                No hay movimientos en este periodo.
                            </td>
                        </tr>
                    @endforelse

                    <tr class="stmt-saldo-row">
                        <td class="ps-4 tabular-nums small">{{ $hasta->format('d/m/Y') }}</td>
                        <td colspan="4"><strong>Saldo final</strong></td>
                        <td class="text-end pe-4 tabular-nums">
                            <strong>{{ \App\Support\Dinero::formato($saldoFinal, $moneda) }}</strong>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection