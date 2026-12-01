@extends('layouts.app')

@section('titulo', 'Reportes · FinanzApp')

@section('contenido')
    <div class="d-flex flex-wrap justify-content-between align-items-end mb-3">
        <div>
            <h1 class="h3 mb-0">Reportes</h1>
            <span class="text-muted">{{ $mesNombre }}</span>
        </div>

        <form action="{{ route('reportes.index') }}" method="GET" class="d-flex align-items-end gap-2">
            <div>
                <label for="mes" class="form-label mb-0 small">Mes</label>
                <input type="month" id="mes" name="mes" value="{{ $mes }}" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary">Ver</button>
        </form>
    </div>

    @unless ($disponible)
        <div class="alert alert-info">
            El módulo de transacciones todavía no está disponible. Cuando se integre, aquí verás tus reportes.
        </div>
    @endunless

    {{-- Resumen mensual --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card text-bg-success h-100"><div class="card-body">
                <div class="small">Ingresos totales</div>
                <div class="fs-4">{{ \App\Support\Dinero::formato($totales['ingresos'], $usuario->moneda) }}</div>
            </div></div>
        </div>
        <div class="col-md-4">
            <div class="card text-bg-danger h-100"><div class="card-body">
                <div class="small">Gastos totales</div>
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

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header">Gastos por categoría</div>
                <div class="card-body">
                    @if ($porCategoria->isEmpty())
                        <p class="text-muted text-center my-4">No hay gastos en este mes.</p>
                    @else
                        <canvas id="grafica-pastel" aria-label="Gastos por categoría" role="img"></canvas>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header">Flujo de efectivo (últimos 6 meses)</div>
                <div class="card-body">
                    @if (empty($flujo['etiquetas']))
                        <p class="text-muted text-center my-4">Sin datos todavía.</p>
                    @else
                        <canvas id="grafica-lineas" aria-label="Ingresos y gastos por mes" role="img"></canvas>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        (function () {
            const categorias = @json($porCategoria->pluck('categoria'));
            const montos = @json($porCategoria->pluck('total')->map(fn ($t) => round((float) $t, 2)));
            const flujo = @json($flujo);
            const moneda = @json($usuario->moneda);

            const dinero = (n) => '$' + Number(n).toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' ' + moneda;
            const colores = ['#0d6efd', '#dc3545', '#198754', '#ffc107', '#6f42c1', '#fd7e14', '#20c997', '#0dcaf0', '#d63384', '#6c757d'];

            const pastel = document.getElementById('grafica-pastel');
            if (pastel && categorias.length) {
                new Chart(pastel, {
                    type: 'pie',
                    data: {
                        labels: categorias,
                        datasets: [{ data: montos, backgroundColor: categorias.map((_, i) => colores[i % colores.length]) }]
                    },
                    options: {
                        plugins: { tooltip: { callbacks: { label: (c) => c.label + ': ' + dinero(c.parsed) } } }
                    }
                });
            }

            const lineas = document.getElementById('grafica-lineas');
            if (lineas && flujo.etiquetas.length) {
                new Chart(lineas, {
                    type: 'line',
                    data: {
                        labels: flujo.etiquetas,
                        datasets: [
                            { label: 'Ingresos', data: flujo.ingresos, borderColor: '#198754', backgroundColor: '#198754', tension: 0.25 },
                            { label: 'Gastos', data: flujo.gastos, borderColor: '#dc3545', backgroundColor: '#dc3545', tension: 0.25 }
                        ]
                    },
                    options: {
                        scales: { y: { beginAtZero: true, ticks: { callback: (v) => '$' + Number(v).toLocaleString('es-MX') } } },
                        plugins: { tooltip: { callbacks: { label: (c) => c.dataset.label + ': ' + dinero(c.parsed.y) } } }
                    }
                });
            }
        })();
    </script>
@endpush
