<?php

namespace App\Http\Controllers;

use App\Services\ResumenFinanciero;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InicioController extends Controller
{
    public function index(Request $request, ResumenFinanciero $resumen): View
    {
        $usuario = $request->user();
        $disponible = $resumen->disponible();

        $totales = ['ingresos' => 0, 'gastos' => 0, 'ahorro' => 0];
        $ultimas = collect();

        if ($disponible) {
            $totales = $resumen->totales($usuario->id, now()->startOfMonth(), now()->endOfMonth());
            $ultimas = $resumen->ultimas($usuario->id, 5);
        }

        return view('inicio.index', [
            'usuario'    => $usuario,
            'disponible' => $disponible,
            'totales'    => $totales,
            'ultimas'    => $ultimas,
            'mes'        => ucfirst(now()->locale('es')->translatedFormat('F Y')),
        ]);
    }
}
