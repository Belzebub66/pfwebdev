<?php

namespace App\Http\Controllers;

use App\Http\Requests\AbonoMetaRequest;
use App\Http\Requests\MetaRequest;
use App\Models\AbonoMeta;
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

        $metas = $request->user()->metas()
            ->withSum('abonos as capital_acumulado', 'monto')
            ->orderBy('fecha_limite')
            ->orderBy('id')
            ->get()
            ->each(function (Meta $meta): void {
                $meta->capital_acumulado = (float) ($meta->capital_acumulado ?? 0);
                $meta->setAttribute(
                    'progreso',
                    (int) round($meta->capital_acumulado / (float) $meta->monto_objetivo * 100)
                );
                $meta->setAttribute('progreso_barra', min(100, $meta->progreso));
            });

        return view('metas.index', [
            'metas' => $metas,
            'moneda' => $request->user()->moneda,
        ]);
    }

    public function store(MetaRequest $request): RedirectResponse
    {
        Gate::authorize('create', Meta::class);

        $request->user()->metas()->create($request->validated());

        return redirect()->route('metas.index')->with('success', 'Meta creada correctamente.');
    }

    public function update(MetaRequest $request, Meta $meta): RedirectResponse
    {
        Gate::authorize('update', $meta);

        $meta->update($request->validated());

        return redirect()->route('metas.index')->with('success', 'Meta actualizada correctamente.');
    }

    public function destroy(Meta $meta): RedirectResponse
    {
        Gate::authorize('delete', $meta);

        $meta->delete();

        return redirect()->route('metas.index')->with('success', 'Meta eliminada correctamente.');
    }

    public function abonar(AbonoMetaRequest $request, Meta $meta): RedirectResponse
    {
        Gate::authorize('create', [AbonoMeta::class, $meta]);

        $meta->abonos()->create($request->validated());

        return redirect()->route('metas.index')->with('success', 'Abono registrado correctamente.');
    }
}
