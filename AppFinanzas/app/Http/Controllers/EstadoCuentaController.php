<?php

namespace App\Http\Controllers;

use App\Models\Transaccion;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Estado de cuenta estilo banco: saldo inicial, movimientos del periodo
 * (cargos = gastos, abonos = ingresos) con saldo corrido y saldo final.
 */
class EstadoCuentaController extends Controller
{
    public function index(Request $request): View
    {
        return view('estado.index', $this->armar($request));
    }

    public function exportar(Request $request): StreamedResponse
    {
        $d = $this->armar($request);
        $nombre = 'estado_de_cuenta_' . $d['desde']->format('Ymd') . '_' . $d['hasta']->format('Ymd') . '.csv';

        return response()->streamDownload(function () use ($d) {
            $salida = fopen('php://output', 'w');
            fwrite($salida, "\xEF\xBB\xBF"); // BOM: Excel abre bien los acentos

            $csv = fn (array $fila) => fputcsv($salida, $fila, ',', '"', '');

            $csv(['Estado de cuenta', $d['usuario']->name, 'Moneda: ' . $d['usuario']->moneda]);
            $csv(['Periodo', $d['desde']->format('d/m/Y'), $d['hasta']->format('d/m/Y')]);
            $csv(['Saldo inicial', number_format($d['saldoInicial'], 2, '.', '')]);
            $csv([]);
            $csv(['Fecha', 'Descripción', 'Categoría', 'Cargo', 'Abono', 'Saldo']);

            foreach ($d['movimientos'] as $m) {
                $csv([
                    $m->fecha_hora->format('d/m/Y H:i'),
                    $this->seguro($m->descripcion),
                    $this->seguro($m->categoria?->nombre ?? 'Sin categoría'),
                    $m->tipo === Transaccion::GASTO ? number_format((float) $m->monto, 2, '.', '') : '',
                    $m->tipo === Transaccion::INGRESO ? number_format((float) $m->monto, 2, '.', '') : '',
                    number_format($m->saldo, 2, '.', ''),
                ]);
            }

            $csv([]);
            $csv(['Total cargos', number_format($d['totalCargos'], 2, '.', '')]);
            $csv(['Total abonos', number_format($d['totalAbonos'], 2, '.', '')]);
            $csv(['Saldo final', number_format($d['saldoFinal'], 2, '.', '')]);

            fclose($salida);
        }, $nombre, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Calcula todo lo que muestran la pantalla y el CSV, siempre para el usuario autenticado. */
    private function armar(Request $request): array
    {
        $request->validate([
            'desde' => 'nullable|date',
            'hasta' => 'nullable|date|after_or_equal:desde',
        ], [
            'desde.date'           => 'La fecha inicial no es válida.',
            'hasta.date'           => 'La fecha final no es válida.',
            'hasta.after_or_equal' => 'La fecha final no puede ser anterior a la inicial.',
        ]);

        $usuario = $request->user();
        $desde = $request->filled('desde') ? Carbon::parse($request->input('desde'))->startOfDay() : now()->startOfMonth();
        $hasta = $request->filled('hasta') ? Carbon::parse($request->input('hasta'))->endOfDay() : now()->endOfMonth();

        // Saldo con el que arranca el periodo: todo lo anterior a la fecha inicial.
        $previo = DB::table('transacciones')
            ->where('user_id', $usuario->id)
            ->where('fecha_hora', '<', $desde)
            ->selectRaw("COALESCE(SUM(CASE WHEN tipo = 'ingreso' THEN monto ELSE -monto END), 0) AS saldo")
            ->first();
        $saldoInicial = round((float) $previo->saldo, 2);

        $movimientos = Transaccion::with('categoria')
            ->where('user_id', $usuario->id)
            ->whereBetween('fecha_hora', [$desde, $hasta])
            ->orderBy('fecha_hora')
            ->orderBy('id')
            ->get();

        $saldo = $saldoInicial;
        $cargos = 0.0;
        $abonos = 0.0;
        foreach ($movimientos as $m) {
            $monto = (float) $m->monto;
            if ($m->tipo === Transaccion::INGRESO) {
                $abonos += $monto;
                $saldo += $monto;
            } else {
                $cargos += $monto;
                $saldo -= $monto;
            }
            $saldo = round($saldo, 2);
            $m->saldo = $saldo; // saldo corrido después de este movimiento
        }

        return [
            'usuario'      => $usuario,
            'desde'        => $desde,
            'hasta'        => $hasta,
            'saldoInicial' => $saldoInicial,
            'movimientos'  => $movimientos,
            'totalCargos'  => round($cargos, 2),
            'totalAbonos'  => round($abonos, 2),
            'saldoFinal'   => $saldo,
        ];
    }

    /** Evita que Excel interprete como fórmula un texto que empieza con = + - @. */
    private function seguro(?string $texto): string
    {
        $texto = (string) $texto;

        return preg_match('/^[=+\-@\t\r]/', $texto) ? "'" . $texto : $texto;
    }
}
