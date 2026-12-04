@extends('layouts.app')

@section('titulo', 'Estado de cuenta · FinanzApp')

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
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h3 mb-0">Estado de cuenta</h1>
            <span class="text-muted">
                {{ $usuario->name }} · Periodo del {{ $desde->format('d/m/Y') }} al {{ $hasta->format('d/m/Y') }} · {{ $moneda }}
            </span>
        </div>
        <div class="d-flex gap-2 d-print-none">
            <button type="button" class="btn btn-outline-secondary" onclick="window.print()">Imprimir</button>
            <a href="{{ route('estado.exportar', $parametros) }}" class="btn btn-outline-success">Descargar CSV</a>
            <a href="{{ route('transacciones.create') }}" class="btn btn-primary">Nueva transacción</a>
        </div>
    </div>

    <form action="{{ route('estado.index') }}" method="GET" class="card card-body mb-3 d-print-none">
        <div class="row g-2 align-items-end">
            <div class="col-md-3">
                <label for="desde" class="form-label small mb-0">Desde</label>
                <input type="date" id="desde" name="desde" value="{{ $desde->format('Y-m-d') }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label for="hasta" class="form-label small mb-0">Hasta</label>
                <input type="date" id="hasta" name="hasta" value="{{ $hasta->format('Y-m-d') }}" class="form-control">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Consultar</button>
            </div>
            <div class="col-md-4 d-flex flex-wrap gap-1 justify-content-md-end">
                @foreach ($atajos as $texto => $rango)
                    <a class="btn btn-sm btn-outline-secondary"
                       href="{{ route('estado.index', ['desde' => $rango[0]->format('Y-m-d'), 'hasta' => $rango[1]->format('Y-m-d')]) }}">{{ $texto }}</a>
                @endforeach
            </div>
        </div>
    </form>

    <div class="row g-3 mb-3">
        <div class="col-6 col-lg-3"><div class="card h-100"><div class="card-body py-2">
            <div class="small text-muted">Saldo inicial</div>
            <div class="fs-5">{{ \App\Support\Dinero::formato($saldoInicial, $moneda) }}</div>
        </div></div></div>
        <div class="col-6 col-lg-3"><div class="card h-100"><div class="card-body py-2">
            <div class="small text-muted">Total de abonos (ingresos)</div>
            <div class="fs-5 text-success">{{ \App\Support\Dinero::formato($totalAbonos, $moneda) }}</div>
        </div></div></div>
        <div class="col-6 col-lg-3"><div class="card h-100"><div class="card-body py-2">
            <div class="small text-muted">Total de cargos (gastos)</div>
            <div class="fs-5 text-danger">{{ \App\Support\Dinero::formato($totalCargos, $moneda) }}</div>
        </div></div></div>
        <div class="col-6 col-lg-3"><div class="card h-100 border-primary"><div class="card-body py-2">
            <div class="small text-muted">Saldo final</div>
            <div class="fs-5 {{ $saldoFinal < 0 ? 'text-danger' : '' }}">{{ \App\Support\Dinero::formato($saldoFinal, $moneda) }}</div>
        </div></div></div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Fecha</th><th>Descripción</th><th>Categoría</th>
                        <th class="text-end">Cargos</th><th class="text-end">Abonos</th><th class="text-end">Saldo</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="table-secondary">
                        <td>{{ $desde->format('d/m/Y') }}</td>
                        <td colspan="4"><strong>Saldo inicial</strong></td>
                        <td class="text-end"><strong>{{ \App\Support\Dinero::formato($saldoInicial, $moneda) }}</strong></td>
                    </tr>
                    @forelse ($movimientos as $m)
                        <tr>
                            <td>{{ $m->fecha_hora->format('d/m/Y H:i') }}</td>
                            <td>{{ $m->descripcion }}</td>
                            <td>{{ $m->categoria?->nombre ?? 'Sin categoría' }}</td>
                            <td class="text-end text-danger">{{ $m->tipo === 'gasto' ? \App\Support\Dinero::formato($m->monto, $moneda) : '' }}</td>
                            <td class="text-end text-success">{{ $m->tipo === 'ingreso' ? \App\Support\Dinero::formato($m->monto, $moneda) : '' }}</td>
                            <td class="text-end {{ $m->saldo < 0 ? 'text-danger' : '' }}">{{ \App\Support\Dinero::formato($m->saldo, $moneda) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">No hay movimientos en este periodo.</td></tr>
                    @endforelse
                    <tr class="table-secondary">
                        <td>{{ $hasta->format('d/m/Y') }}</td>
                        <td colspan="4"><strong>Saldo final</strong></td>
                        <td class="text-end"><strong>{{ \App\Support\Dinero::formato($saldoFinal, $moneda) }}</strong></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
