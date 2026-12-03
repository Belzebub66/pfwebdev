<?php

namespace App\Http\Controllers;

use App\Http\Requests\TransaccionRequest;
use App\Models\Categoria;
use App\Models\Transaccion;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TransaccionController extends Controller
{
    public function index(Request $request): View
    {
        $filtros = $request->validate([
            'desde'        => 'nullable|date',
            'hasta'        => 'nullable|date|after_or_equal:desde',
            'tipo'         => ['nullable', Rule::in(Transaccion::TIPOS)],
            'categoria_id' => 'nullable|integer',
        ], [
            'desde.date'            => 'La fecha inicial no es válida.',
            'hasta.date'            => 'La fecha final no es válida.',
            'hasta.after_or_equal'  => 'La fecha final no puede ser anterior a la inicial.',
            'tipo.in'               => 'El tipo debe ser ingreso o gasto.',
        ]);

        // Siempre se parte del usuario autenticado: nadie ve movimientos ajenos.
        $base = Transaccion::query()
            ->where('user_id', $request->user()->id)
            ->when($filtros['desde'] ?? null, fn ($q, $d) => $q->where('fecha_hora', '>=', Carbon::parse($d)->startOfDay()))
            ->when($filtros['hasta'] ?? null, fn ($q, $h) => $q->where('fecha_hora', '<=', Carbon::parse($h)->endOfDay()))
            ->when($filtros['tipo'] ?? null, fn ($q, $t) => $q->where('tipo', $t))
            ->when($filtros['categoria_id'] ?? null, fn ($q, $c) => $q->where('categoria_id', $c));

        $suma = (clone $base)
            ->selectRaw("COALESCE(SUM(CASE WHEN tipo = 'ingreso' THEN monto ELSE 0 END), 0) AS ingresos")
            ->selectRaw("COALESCE(SUM(CASE WHEN tipo = 'gasto' THEN monto ELSE 0 END), 0) AS gastos")
            ->first();

        $transacciones = (clone $base)
            ->with('categoria')
            ->orderByDesc('fecha_hora')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('transacciones.index', [
            'usuario'       => $request->user(),
            'transacciones' => $transacciones,
            'categorias'    => Categoria::orderBy('tipo')->orderBy('nombre')->get(),
            'filtros'       => $filtros,
            'ingresos'      => (float) $suma->ingresos,
            'gastos'        => (float) $suma->gastos,
        ]);
    }

    public function create(): View
    {
        return view('transacciones.create', [
            'categorias' => Categoria::orderBy('tipo')->orderBy('nombre')->get(),
        ]);
    }

    public function store(TransaccionRequest $request): RedirectResponse
    {
        $request->user()->transacciones()->create($request->validated());

        return redirect()->route('transacciones.index')->with('success', 'Movimiento registrado correctamente.');
    }

    public function edit(Transaccion $transaccion): View
    {
        Gate::authorize('update', $transaccion);

        return view('transacciones.edit', [
            'transaccion' => $transaccion,
            'categorias'  => Categoria::orderBy('tipo')->orderBy('nombre')->get(),
        ]);
    }

    public function update(TransaccionRequest $request, Transaccion $transaccion): RedirectResponse
    {
        Gate::authorize('update', $transaccion);

        $transaccion->update($request->validated());

        return redirect()->route('transacciones.index')->with('success', 'Movimiento actualizado correctamente.');
    }

    public function destroy(Transaccion $transaccion): RedirectResponse
    {
        Gate::authorize('delete', $transaccion);

        $transaccion->delete();

        return redirect()->route('transacciones.index')->with('success', 'Movimiento eliminado.');
    }
}
