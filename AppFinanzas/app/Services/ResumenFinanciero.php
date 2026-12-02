<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Consultas agregadas para el inicio y los reportes.
 * Lee la tabla `transacciones` (módulo B, Integrante 2): user_id, categoria_id,
 * tipo ('ingreso' o 'gasto'), monto, fecha_hora, descripcion.
 * Todas las consultas filtran por el usuario recibido: nadie ve datos ajenos.
 */
class ResumenFinanciero
{
    public const INGRESO = 'ingreso';
    public const GASTO = 'gasto';

    /** El módulo de transacciones puede no estar integrado todavía en main. */
    public function disponible(): bool
    {
        return Schema::hasTable('transacciones');
    }

    /** Ingresos, gastos y ahorro neto entre dos fechas. */
    public function totales(int $userId, Carbon $inicio, Carbon $fin): array
    {
        $ingresos = $this->sumaPorTipo($userId, self::INGRESO, $inicio, $fin);
        $gastos = $this->sumaPorTipo($userId, self::GASTO, $inicio, $fin);

        return [
            'ingresos' => $ingresos,
            'gastos'   => $gastos,
            'ahorro'   => $ingresos - $gastos,
        ];
    }

    /** Gasto del periodo agrupado por categoría (para la gráfica de pastel). */
    public function gastosPorCategoria(int $userId, Carbon $inicio, Carbon $fin): Collection
    {
        return DB::table('transacciones as t')
            ->leftJoin('categorias as c', 'c.id', '=', 't.categoria_id')
            ->where('t.user_id', $userId)
            ->whereRaw('LOWER(t.tipo) = ?', [self::GASTO])
            ->whereBetween('t.fecha_hora', [$inicio, $fin])
            ->selectRaw('COALESCE(c.nombre, ?) as categoria, SUM(t.monto) as total', ['Sin categoría'])
            ->groupBy('c.id', 'c.nombre')
            ->orderByDesc('total')
            ->get();
    }

    /** Ingresos y gastos de los últimos N meses (para la gráfica de líneas). */
    public function flujoMensual(int $userId, Carbon $hasta, int $meses = 6): array
    {
        $etiquetas = [];
        $ingresos = [];
        $gastos = [];

        for ($i = $meses - 1; $i >= 0; $i--) {
            $mes = $hasta->copy()->startOfMonth()->subMonthsNoOverflow($i);
            $totales = $this->totales($userId, $mes->copy()->startOfMonth(), $mes->copy()->endOfMonth());

            $etiquetas[] = ucfirst($mes->locale('es')->translatedFormat('M Y'));
            $ingresos[] = round($totales['ingresos'], 2);
            $gastos[] = round($totales['gastos'], 2);
        }

        return compact('etiquetas', 'ingresos', 'gastos');
    }

    /** Últimos movimientos del usuario. */
    public function ultimas(int $userId, int $limite = 5): Collection
    {
        return DB::table('transacciones as t')
            ->leftJoin('categorias as c', 'c.id', '=', 't.categoria_id')
            ->where('t.user_id', $userId)
            ->orderByDesc('t.fecha_hora')
            ->orderByDesc('t.id')
            ->limit($limite)
            ->get(['t.id', 't.tipo', 't.monto', 't.fecha_hora', 't.descripcion', 'c.nombre as categoria'])
            ->map(function ($fila) {
                $fila->fecha_hora = Carbon::parse($fila->fecha_hora);
                return $fila;
            });
    }

    private function sumaPorTipo(int $userId, string $tipo, Carbon $inicio, Carbon $fin): float
    {
        return (float) DB::table('transacciones')
            ->where('user_id', $userId)
            ->whereRaw('LOWER(tipo) = ?', [$tipo])
            ->whereBetween('fecha_hora', [$inicio, $fin])
            ->sum('monto');
    }
}
