@extends('layouts.app')

@section('titulo', 'Inicio · FinanzApp')

@section('contenido')
    <h1 class="h3">Hola, {{ $usuario->name }}</h1>
    <p class="text-muted">Resumen de {{ $mes }}</p>

    <div class="d-flex flex-wrap gap-2 mb-3">
        @if (Route::has('transacciones.create'))
            <a href="{{ route('transacciones.create') }}" class="btn btn-primary">Nueva transacción</a>
        @endif
        @if (Route::has('estado.index'))
            <a href="{{ route('estado.index') }}" class="btn btn-outline-primary">Estado de cuenta</a>
        @endif
    </div>

    @unless ($disponible)
        <div class="alert alert-info">
            El módulo de transacciones todavía no está disponible. Cuando se integre, aquí verás tu balance del mes.
        </div>
    @endunless

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card text-bg-success h-100"><div class="card-body">
                <div class="small">Ingresos del mes</div>
                <div class="fs-4">{{ \App\Support\Dinero::formato($totales['ingresos'], $usuario->moneda) }}</div>
            </div></div>
        </div>
        <div class="col-md-4">
            <div class="card text-bg-danger h-100"><div class="card-body">
                <div class="small">Gastos del mes</div>
                <div class="fs-4">{{ \App\Support\Dinero::formato($totales['gastos'], $usuario->moneda) }}</div>
            </div></div>
        </div>
        <div class="col-md-4">
            <div class="card {{ $totales['ahorro'] >= 0 ? 'text-bg-primary' : 'text-bg-warning' }} h-100"><div class="card-body">
                <div class="small">Ahorro neto</div>
                <div class="fs-4">{{ \App\Support\Dinero::formato($totales['ahorro'], $usuario->moneda) }}</div>
            </div></div>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Últimos movimientos</span>
            <a href="{{ route('reportes.index') }}" class="btn btn-sm btn-outline-primary">Ver reportes</a>
        </div>
        <div class="card-body p-0">
            <table class="table mb-0">
                <thead>
                    <tr><th>Fecha</th><th>Tipo</th><th>Categoría</th><th>Descripción</th><th class="text-end">Monto</th></tr>
                </thead>
                <tbody>
                    @forelse ($ultimas as $mov)
                        <tr>
                            <td>{{ $mov->fecha_hora->format('d/m/Y H:i') }}</td>
                            <td>
                                <span class="badge {{ strtolower($mov->tipo) === 'ingreso' ? 'bg-success' : 'bg-danger' }}">
                                    {{ ucfirst(strtolower($mov->tipo)) }}
                                </span>
                            </td>
                            <td>{{ $mov->categoria ?? 'Sin categoría' }}</td>
                            <td>{{ $mov->descripcion }}</td>
                            <td class="text-end">{{ \App\Support\Dinero::formato($mov->monto, $usuario->moneda) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-3">Aún no tienes movimientos registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
