<?php

namespace App\Http\Controllers;

use App\Services\ResumenFinanciero;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReporteController extends Controller
{
    public function index(Request $request, ResumenFinanciero $resumen): View
    {
        $request->validate(['mes' => 'nullable|date_format:Y-m'], [
            'mes.date_format' => 'El mes debe tener el formato AAAA-MM.',
        ]);

        $mes = $request->input('mes') ?: now()->format('Y-m');
        $inicio = Carbon::createFromFormat('Y-m-d', $mes . '-01')->startOfDay();
        $fin = $inicio->copy()->endOfMonth();

        $usuario = $request->user();
        $disponible = $resumen->disponible();

        $totales = ['ingresos' => 0, 'gastos' => 0, 'ahorro' => 0];
        $porCategoria = collect();
        $flujo = ['etiquetas' => [], 'ingresos' => [], 'gastos' => []];

        if ($disponible) {
            $totales = $resumen->totales($usuario->id, $inicio, $fin);
            $porCategoria = $resumen->gastosPorCategoria($usuario->id, $inicio, $fin);
            $flujo = $resumen->flujoMensual($usuario->id, $inicio, 6);
        }

        return view('reportes.index', [
            'usuario'      => $usuario,
            'disponible'   => $disponible,
            'mes'          => $mes,
            'mesNombre'    => ucfirst($inicio->locale('es')->translatedFormat('F Y')),
            'totales'      => $totales,
            'porCategoria' => $porCategoria,
            'flujo'        => $flujo,
        ]);
    }
}
