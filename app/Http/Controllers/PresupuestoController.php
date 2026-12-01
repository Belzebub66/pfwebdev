<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Presupueto;
use App\Models\Transaccion;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PresupuestoController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Presupueto::class);

        $validated = $request->validate([
            'mes' => ['nullable', 'date_format:Y-m'],
        ]);
        $mes = $validated['mes'] ?? now()->format('Y-m');
        $inicio = $mes.'-01';
        $fin = date('Y-m-t', strtotime($inicio));
        $userId = $request->user()->id;

        $gastos = Transaccion::query()
            ->where('user_id', $userId)
            ->where('tipo', 'gasto')
            ->whereBetween('fecha', [$inicio, $fin])
            ->selectRaw('categoria_id, SUM(monto) as total')
            ->groupBy('categoria_id')
            ->pluck('total', 'categoria_id');

        $presupuestos = Presupueto::query()
            ->with('categoria')
            ->where('user_id', $userId)
            ->whereDate('mes', $inicio)
            ->orderBy('categoria_id')
            ->get()
            ->each(function (Presupueto $presupuesto) use ($gastos): void {
                $consumido = (float) ($gastos[$presupuesto->categoria_id] ?? 0);
                $porcentaje = $presupuesto->limite_mensual > 0
                    ? (int) round($consumido / (float) $presupuesto->limite_mensual * 100)
                    : 0;

                $presupuesto->setAttribute('consumido', $consumido);
                $presupuesto->setAttribute('porcentaje_consumido', $porcentaje);
                $presupuesto->setAttribute(
                    'color_progreso',
                    $porcentaje >= 90 ? '#dc2626' : ($porcentaje >= 70 ? '#eab308' : '#16a34a')
                );
            });

        $categorias = Categoria::query()
            ->where('user_id', $userId)
            ->where('tipo', 'gasto')
            ->orderBy('nombre')
            ->get();

        return view('presupuestos.index', compact('presupuestos', 'categorias', 'mes'));
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Presupueto::class);

        $userId = $request->user()->id;
        $validated = $request->validate([
            'categoria_id' => [
                'required',
                Rule::exists('categorias', 'id')
                    ->where(fn (Builder $query) => $query->where('user_id', $userId)->where('tipo', 'gasto')),
            ],
            'mes' => ['required', 'date_format:Y-m'],
            'limite_mensual' => ['required', 'numeric', 'gt:0', 'max:9999999999.99'],
        ]);

        $mes = $validated['mes'].'-01';
        $duplicado = Presupueto::query()
            ->where('user_id', $userId)
            ->where('categoria_id', $validated['categoria_id'])
            ->whereDate('mes', $mes)
            ->exists();

        if ($duplicado) {
            return back()
                ->withErrors(['categoria_id' => 'Ya existe un presupuesto para esta categoría y mes.'])
                ->withInput();
        }

        $request->user()->presupuestos()->create([
            ...$validated,
            'mes' => $mes,
        ]);

        return redirect()->route('presupuestos.index', ['mes' => $validated['mes']])
            ->with('status', 'Presupuesto creado correctamente.');
    }

    public function update(Request $request, Presupueto $presupuesto): RedirectResponse
    {
        Gate::authorize('update', $presupuesto);

        $userId = $request->user()->id;
        $validated = $request->validate([
            'categoria_id' => [
                'required',
                Rule::exists('categorias', 'id')
                    ->where(fn (Builder $query) => $query->where('user_id', $userId)->where('tipo', 'gasto')),
            ],
            'mes' => ['required', 'date_format:Y-m'],
            'limite_mensual' => ['required', 'numeric', 'gt:0', 'max:9999999999.99'],
        ]);

        $mes = $validated['mes'].'-01';
        $duplicado = Presupueto::query()
            ->where('user_id', $userId)
            ->where('categoria_id', $validated['categoria_id'])
            ->whereDate('mes', $mes)
            ->whereKeyNot($presupuesto->id)
            ->exists();

        if ($duplicado) {
            return back()
                ->withErrors(['categoria_id' => 'Ya existe un presupuesto para esta categoría y mes.'])
                ->withInput();
        }

        $presupuesto->update([
            ...$validated,
            'mes' => $mes,
        ]);

        return redirect()->route('presupuestos.index', ['mes' => $validated['mes']])
            ->with('status', 'Presupuesto actualizado correctamente.');
    }

    public function destroy(Presupueto $presupuesto): RedirectResponse
    {
        Gate::authorize('delete', $presupuesto);

        $mes = $presupuesto->mes->format('Y-m');
        $presupuesto->delete();

        return redirect()->route('presupuestos.index', ['mes' => $mes])
            ->with('status', 'Presupuesto eliminado correctamente.');
    }
}
