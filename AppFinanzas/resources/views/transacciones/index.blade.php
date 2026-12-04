@extends('layouts.app')

@section('titulo', 'Transacciones · FinanzApp')

@section('contenido')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Transacciones</h1>
        <div class="d-flex gap-2">
            @if (Route::has('estado.index'))
                <a href="{{ route('estado.index') }}" class="btn btn-outline-primary">Estado de cuenta</a>
            @endif
            <a href="{{ route('transacciones.create') }}" class="btn btn-primary">Nueva transacción</a>
        </div>
    </div>

    <form action="{{ route('transacciones.index') }}" method="GET" class="card card-body mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-md-2">
                <label for="desde" class="form-label small mb-0">Desde</label>
                <input type="date" id="desde" name="desde" value="{{ $filtros['desde'] ?? '' }}" class="form-control">
            </div>
            <div class="col-md-2">
                <label for="hasta" class="form-label small mb-0">Hasta</label>
                <input type="date" id="hasta" name="hasta" value="{{ $filtros['hasta'] ?? '' }}" class="form-control">
            </div>
            <div class="col-md-2">
                <label for="tipo" class="form-label small mb-0">Tipo</label>
                <select id="tipo" name="tipo" class="form-select">
                    <option value="">Todos</option>
                    @foreach (\App\Models\Transaccion::TIPOS as $tipo)
                        <option value="{{ $tipo }}" {{ ($filtros['tipo'] ?? '') === $tipo ? 'selected' : '' }}>{{ ucfirst($tipo) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="categoria_id" class="form-label small mb-0">Categoría</label>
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
                <button type="submit" class="btn btn-primary">Filtrar</button>
                <a href="{{ route('transacciones.index') }}" class="btn btn-outline-secondary">Limpiar</a>
            </div>
        </div>
    </form>

    <div class="row g-3 mb-3">
        <div class="col-md-4"><div class="card text-bg-success"><div class="card-body py-2">
            <div class="small">Ingresos (según filtros)</div>
            <div class="fs-5">{{ \App\Support\Dinero::formato($ingresos, $usuario->moneda) }}</div>
        </div></div></div>
        <div class="col-md-4"><div class="card text-bg-danger"><div class="card-body py-2">
            <div class="small">Gastos (según filtros)</div>
            <div class="fs-5">{{ \App\Support\Dinero::formato($gastos, $usuario->moneda) }}</div>
        </div></div></div>
        <div class="col-md-4"><div class="card {{ $ingresos - $gastos >= 0 ? 'text-bg-primary' : 'text-bg-warning' }}"><div class="card-body py-2">
            <div class="small">Balance</div>
            <div class="fs-5">{{ \App\Support\Dinero::formato($ingresos - $gastos, $usuario->moneda) }}</div>
        </div></div></div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Fecha</th><th>Tipo</th><th>Categoría</th><th>Descripción</th>
                        <th class="text-end">Monto</th><th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transacciones as $mov)
                        <tr>
                            <td>{{ $mov->fecha_hora->format('d/m/Y H:i') }}</td>
                            <td>
                                <span class="badge {{ $mov->tipo === 'ingreso' ? 'bg-success' : 'bg-danger' }}">{{ ucfirst($mov->tipo) }}</span>
                            </td>
                            <td>{{ $mov->categoria?->nombre ?? 'Sin categoría' }}</td>
                            <td>{{ $mov->descripcion }}</td>
                            <td class="text-end">{{ \App\Support\Dinero::formato($mov->monto, $usuario->moneda) }}</td>
                            <td class="text-end">
                                <a href="{{ route('transacciones.edit', $mov) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                <form action="{{ route('transacciones.destroy', $mov) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('¿Eliminar este movimiento?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-4 text-muted">No hay movimientos con estos filtros.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $transacciones->links('pagination::bootstrap-5') }}
    </div>
@endsection
