<?php

namespace App\Http\Controllers;

use App\Http\Requests\PresupuestoRequest;
use App\Models\Categoria;
use App\Models\Presupuesto;
use App\Models\Transaccion;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PresupuestoController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Presupuesto::class);

        $filtros = $request->validate([
            'mes' => ['nullable', 'date_format:Y-m'],
        ]);
        $mes = Carbon::createFromFormat('Y-m', $filtros['mes'] ?? now()->format('Y-m'))->startOfMonth();
        $inicio = $mes->copy()->startOfMonth();
        $fin = $mes->copy()->endOfMonth();

        $gastos = Transaccion::query()
            ->where('user_id', $request->user()->id)
            ->where('tipo', Transaccion::GASTO)
            ->whereBetween('fecha_hora', [$inicio, $fin])
            ->selectRaw('categoria_id, SUM(monto) as total')
            ->groupBy('categoria_id')
            ->pluck('total', 'categoria_id');

        $presupuestos = Presupuesto::query()
            ->whereBelongsTo($request->user())
            ->with('categoria')
            ->where('mes', $mes->format('Y-m'))
            ->orderBy('categoria_id')
            ->get()
            ->each(function (Presupuesto $presupuesto) use ($gastos): void {
                $consumido = (float) ($gastos[$presupuesto->categoria_id] ?? 0);
                $porcentajeExacto = $consumido / (float) $presupuesto->limite_mensual * 100;

                $presupuesto->setAttribute('consumido', $consumido);
                $presupuesto->setAttribute('porcentaje_consumido', (int) round($porcentajeExacto));
                $presupuesto->setAttribute(
                    'color_alerta',
                    $porcentajeExacto >= 90 ? 'danger' : ($porcentajeExacto >= 70 ? 'warning' : 'success')
                );
            });

        return view('presupuestos.index', [
            'presupuestos' => $presupuestos,
            'categorias' => Categoria::query()
                ->where('tipo', 'gasto')
                ->orderBy('nombre')
                ->get(),
            'mes' => $mes,
            'moneda' => $request->user()->moneda,
        ]);
    }

    public function store(PresupuestoRequest $request): RedirectResponse
    {
        Gate::authorize('create', Presupuesto::class);

        $presupuesto = $request->user()->presupuestos()->create($request->validated());

        return redirect()->route('presupuestos.index', ['mes' => $presupuesto->mes])
            ->with('success', 'Presupuesto creado correctamente.');
    }

    public function update(PresupuestoRequest $request, Presupuesto $presupuesto): RedirectResponse
    {
        Gate::authorize('update', $presupuesto);

        $presupuesto->update($request->validated());

        return redirect()->route('presupuestos.index', ['mes' => $presupuesto->mes])
            ->with('success', 'Presupuesto actualizado correctamente.');
    }

    public function destroy(Presupuesto $presupuesto): RedirectResponse
    {
        Gate::authorize('delete', $presupuesto);

        $mes = $presupuesto->mes;
        $presupuesto->delete();

        return redirect()->route('presupuestos.index', ['mes' => $mes])
            ->with('success', 'Presupuesto eliminado correctamente.');
    }
}
