@extends('layouts.app')

@section('titulo', 'Reportes · FinanzApp')

@push('styles')
<style>
    .report-hero {
        background: linear-gradient(135deg, #072146 0%, #0d3b75 100%);
        color: #ffffff;
        border: none;
        border-radius: 18px;
        box-shadow: 0 10px 24px rgba(7, 33, 70, 0.16);
    }

    .report-kpi {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        transition: transform 0.16s ease, box-shadow 0.16s ease;
    }

    .report-kpi:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 22px rgba(15, 23, 42, 0.07);
    }

    .report-kpi-ingreso {
        border-top: 4px solid #15803d;
    }

    .report-kpi-gasto {
        border-top: 4px solid #b91c1c;
    }

    .report-kpi-ahorro-pos {
        border-top: 4px solid #0066cc;
    }

    .report-kpi-ahorro-neg {
        border-top: 4px solid #d97706;
    }

    .report-kpi-label {
        font-size: 0.76rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748b;
    }

    .report-kpi-value {
        font-size: 1.5rem;
        font-weight: 800;
        letter-spacing: -0.02em;
    }

    .report-card-head {
        background-color: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 1rem 1.35rem;
    }

    .report-filter .form-label {
        font-size: 0.75rem;
        font-weight: 600;
        color: rgba(255, 255, 255, 0.82);
    }

    .report-filter .form-control {
        border-radius: 10px;
        border: 1px solid rgba(255, 255, 255, 0.25);
        background-color: rgba(255, 255, 255, 0.96);
        color: #0f172a;
    }
</style>
@endpush

@section('contenido')
    <div class="report-hero p-4 mb-4">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3">
            <div>
                <div class="text-uppercase small fw-semibold mb-1" style="color: #93c5fd; letter-spacing: 0.06em;">
                    Análisis y métricas financieras
                </div>
                <h1 class="h3 fw-bold mb-1 text-white">Reportes</h1>
                <div class="small" style="color: rgba(255, 255, 255, 0.8);">{{ $mesNombre }}</div>
            </div>

            <form action="{{ route('reportes.index') }}" method="GET" class="report-filter d-flex align-items-end gap-2">
                <div>
                    <label for="mes" class="form-label mb-1">Mes</label>
                    <input type="month" id="mes" name="mes" value="{{ $mes }}" class="form-control">
                </div>
                <button type="submit" class="btn btn-light fw-semibold px-3 py-2 rounded-3" style="color: #072146;">
                    Ver
                </button>
            </form>
        </div>
    </div>

    @unless ($disponible)
        <div class="alert alert-info bank-alert mb-4">
            El módulo de transacciones todavía no está disponible. Cuando se integre, aquí verás tus reportes.
        </div>
    @endunless

    {{-- Resumen mensual --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="report-kpi report-kpi-ingreso h-100">
                <div class="card-body p-4">
                    <div class="report-kpi-label mb-2">Ingresos totales</div>
                    <div class="report-kpi-value tabular-nums text-success">
                        {{ \App\Support\Dinero::formato($totales['ingresos'], $usuario->moneda) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="report-kpi report-kpi-gasto h-100">
                <div class="card-body p-4">
                    <div class="report-kpi-label mb-2">Gastos totales</div>
                    <div class="report-kpi-value tabular-nums text-danger">
                        {{ \App\Support\Dinero::formato($totales['gastos'], $usuario->moneda) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="report-kpi {{ $totales['ahorro'] >= 0 ? 'report-kpi-ahorro-pos' : 'report-kpi-ahorro-neg' }} h-100">
                <div class="card-body p-4">
                    <div class="report-kpi-label mb-2">Ahorro neto</div>
                    <div class="report-kpi-value tabular-nums {{ $totales['ahorro'] >= 0 ? 'text-primary' : 'text-warning' }}">
                        {{ \App\Support\Dinero::formato($totales['ahorro'], $usuario->moneda) }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="bank-card h-100 overflow-hidden">
                <div class="report-card-head">
                    <h2 class="h6 fw-bold mb-0">Gastos por categoría</h2>
                    <div class="small text-muted">Distribución del mes seleccionado</div>
                </div>
                <div class="p-4 d-flex align-items-center justify-content-center" style="min-height: 290px;">
                    @if ($porCategoria->isEmpty())
                        <p class="text-muted text-center my-4 mb-0">No hay gastos en este mes.</p>
                    @else
                        <canvas id="grafica-pastel" aria-label="Gastos por categoría" role="img"></canvas>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="bank-card h-100 overflow-hidden">
                <div class="report-card-head">
                    <h2 class="h6 fw-bold mb-0">Flujo de efectivo (últimos 6 meses)</h2>
                    <div class="small text-muted">Comparativa de ingresos frente a gastos</div>
                </div>
                <div class="p-4 d-flex align-items-center justify-content-center" style="min-height: 290px;">
                    @if (empty($flujo['etiquetas']))
                        <p class="text-muted text-center my-4 mb-0">Sin datos todavía.</p>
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
            const colores = ['#072146', '#0066cc', '#15803d', '#b91c1c', '#d97706', '#4f46e5', '#0891b2', '#be185d', '#475569', '#65a30d'];

            const pastel = document.getElementById('grafica-pastel');
            if (pastel && categorias.length) {
                new Chart(pastel, {
                    type: 'pie',
                    data: {
                        labels: categorias,
                        datasets: [{
                            data: montos,
                            backgroundColor: categorias.map((_, i) => colores[i % colores.length]),
                            borderColor: '#ffffff',
                            borderWidth: 2
                        }]
                    },
                    options: {
                        plugins: {
                            legend: { position: 'bottom' },
                            tooltip: { callbacks: { label: (c) => c.label + ': ' + dinero(c.parsed) } }
                        }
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
                            {
                                label: 'Ingresos',
                                data: flujo.ingresos,
                                borderColor: '#15803d',
                                backgroundColor: '#15803d',
                                tension: 0.25,
                                borderWidth: 2.5
                            },
                            {
                                label: 'Gastos',
                                data: flujo.gastos,
                                borderColor: '#b91c1c',
                                backgroundColor: '#b91c1c',
                                tension: 0.25,
                                borderWidth: 2.5
                            }
                        ]
                    },
                    options: {
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: { callback: (v) => '$' + Number(v).toLocaleString('es-MX') }
                            }
                        },
                        plugins: {
                            legend: { position: 'bottom' },
                            tooltip: { callbacks: { label: (c) => c.dataset.label + ': ' + dinero(c.parsed.y) } }
                        }
                    }
                });
            }
        })();
    </script>
@endpush