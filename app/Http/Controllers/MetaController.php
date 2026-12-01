<?php

namespace App\Http\Controllers;

use App\Models\Meta;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class MetaController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Meta::class);

        $metas = Meta::query()
            ->where('user_id', $request->user()->id)
            ->withSum('abonos as capital_acumulado', 'monto')
            ->with('abonos')
            ->orderBy('fecha_limite')
            ->get()
            ->each(function (Meta $meta): void {
                $meta->capital_acumulado = (float) ($meta->capital_acumulado ?? 0);
                $meta->progreso = (int) round(
                    $meta->capital_acumulado / (float) $meta->monto_objetivo * 100
                );
                $meta->progreso_barra = min(100, $meta->progreso);
            });

        return view('metas.index', compact('metas'));
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Meta::class);

        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:120'],
            'monto_objetivo' => ['required', 'numeric', 'gt:0', 'max:9999999999.99'],
            'fecha_limite' => ['required', 'date'],
        ]);

        $request->user()->metas()->create($validated);

        return redirect()->route('metas.index')
            ->with('status', 'Meta creada correctamente.');
    }

    public function update(Request $request, Meta $meta): RedirectResponse
    {
        Gate::authorize('update', $meta);

        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:120'],
            'monto_objetivo' => ['required', 'numeric', 'gt:0', 'max:9999999999.99'],
            'fecha_limite' => ['required', 'date'],
        ]);

        $meta->update($validated);

        return redirect()->route('metas.index')
            ->with('status', 'Meta actualizada correctamente.');
    }

    public function destroy(Meta $meta): RedirectResponse
    {
        Gate::authorize('delete', $meta);

        $meta->delete();

        return redirect()->route('metas.index')
            ->with('status', 'Meta y abonos eliminados correctamente.');
    }

    public function abonar(Request $request, Meta $meta): RedirectResponse
    {
        Gate::authorize('update', $meta);

        $validated = $request->validate([
            'monto' => ['required', 'numeric', 'gt:0', 'max:9999999999.99'],
            'fecha' => ['required', 'date'],
        ]);

        $meta->abonos()->create($validated);

        return redirect()->route('metas.index')
            ->with('status', 'Abono registrado correctamente.');
    }
}
